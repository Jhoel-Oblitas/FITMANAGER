<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\Asistencia;
use App\Models\Membresia;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AccesoQRController extends Controller
{
    /**
     * Genera el código diario determinístico para el QR de puerta del Kiosko.
     */
    public static function generarCodigoPuertaDiario(?Carbon $fecha = null): string
    {
        $fechaBase = ($fecha ?? Carbon::today())->toDateString();

        return substr(hash_hmac('sha256', 'fitmanager-puerta-'.$fechaBase, (string) config('app.key')), 0, 16);
    }

    /**
     * Verifica si un código de puerta QR corresponde al día actual (o ayer por tolerancia de medianoche).
     */
    public static function esCodigoPuertaValido(?string $codigo): bool
    {
        if (! $codigo) {
            return false;
        }

        $hoy = self::generarCodigoPuertaDiario(Carbon::today());
        $ayer = self::generarCodigoPuertaDiario(Carbon::yesterday());

        return hash_equals($hoy, $codigo) || hash_equals($ayer, $codigo);
    }

    /**
     * Cliente genera un código QR temporal dinámico si su membresía está vigente.
     */
    public function generar(Request $request): JsonResponse
    {
        $user = auth()->user();

        Membresia::sincronizarEstadosVencidos();

        $membresiaActiva = $user->membresias()
            ->vigentesReales()
            ->with('plan')
            ->latest('fecha_fin')
            ->first();

        if (! $membresiaActiva) {
            return response()->json([
                'error' => 'No tienes una membresía vigente. Renueva tu plan desde la sección Membresía para activar tu pase QR.',
            ], 403);
        }

        $token = 'FMQR-'.Str::random(36);
        $user->update(['codigo_qr_token' => $token]);

        $asistenciaActiva = Asistencia::where('id_usuario', $user->id_usuario)
            ->whereNull('fecha_hora_salida')
            ->whereDate('fecha_hora_entrada', Carbon::today())
            ->first();

        return response()->json([
            'token' => $token,
            'codigo_corto' => strtoupper(substr($token, 5, 8)),
            'accion_sugerida' => $asistenciaActiva ? 'salida' : 'entrada',
            'en_sala' => (bool) $asistenciaActiva,
            'plan' => $membresiaActiva->plan->nombre_plan ?? 'Plan Activo',
            'dias_restantes' => $membresiaActiva->diasRestantes(),
            'expira_en_segundos' => 60,
            'mensaje' => 'Pase QR temporal generado exitosamente.',
        ]);
    }

    /**
     * Recepción/Kiosko valida el QR del atleta (o su CI en mostrador) y registra Entrada o Salida.
     */
    public function validar(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required|string|max:255',
        ]);

        $rawInput = trim((string) $request->input('token'));
        $tokenBuscado = $this->extraerTokenDeEntrada($rawInput);

        $user = Usuario::where('codigo_qr_token', $tokenBuscado)->first();

        // Fallback cómodo para recepción: permitir validar ingresando el CI del atleta
        if (! $user && auth()->check()) {
            $rolActual = strtoupper(auth()->user()->rol->nombre_rol ?? '');
            if (in_array($rolActual, ['RECEPCION', 'RECEPCIONISTA', 'ADMIN', 'ADMINISTRADOR'], true)) {
                $user = Usuario::where('ci_nit', $rawInput)->first();
            }
        }

        if (! $user) {
            return response()->json([
                'error' => 'Código QR inválido o expirado. Solicita al atleta generar un nuevo pase.',
            ], 404);
        }

        if ($user->estado !== 'Activo') {
            return response()->json([
                'error' => 'La cuenta de '.$user->nombre.' se encuentra '.strtolower($user->estado).'.',
            ], 403);
        }

        Membresia::sincronizarEstadosVencidos();

        $hoy = Carbon::today();
        $asistenciaActiva = Asistencia::where('id_usuario', $user->id_usuario)
            ->whereNull('fecha_hora_salida')
            ->whereDate('fecha_hora_entrada', $hoy)
            ->latest('fecha_hora_entrada')
            ->first();

        // Si ya está entrenando hoy, el escaneo marca su salida limpiamente
        if ($asistenciaActiva) {
            $ahora = Carbon::now();
            $asistenciaActiva->update(['fecha_hora_salida' => $ahora]);
            $user->update(['codigo_qr_token' => null]);

            $duracionMin = max(1, (int) $asistenciaActiva->fecha_hora_entrada->diffInMinutes($ahora));
            $aforoActual = Asistencia::whereNull('fecha_hora_salida')
                ->whereDate('fecha_hora_entrada', $hoy)
                ->count();

            return response()->json([
                'success' => true,
                'accion' => 'salida',
                'atleta' => trim($user->nombre.' '.$user->apellido),
                'ci' => $user->ci_nit,
                'hora' => $ahora->format('H:i'),
                'duracion_min' => $duracionMin,
                'aforo_actual' => $aforoActual,
                'mensaje' => 'Salida registrada para '.$user->nombre.' '.$user->apellido.' ('.$duracionMin.' min en sala).',
            ]);
        }

        // Si va a entrar, verificar membresía vigente real
        $membresiaActiva = $user->membresias()
            ->vigentesReales()
            ->with('plan')
            ->latest('fecha_fin')
            ->first();

        if (! $membresiaActiva) {
            return response()->json([
                'error' => 'Acceso denegado: la membresía de '.$user->nombre.' '.$user->apellido.' está vencida o inactiva.',
            ], 403);
        }

        $ahora = Carbon::now();
        $asistencia = Asistencia::create([
            'id_usuario' => $user->id_usuario,
            'fecha_hora_entrada' => $ahora,
            'fecha_hora_salida' => null,
        ]);

        // Invalidar el QR temporal tras un solo uso
        $user->update(['codigo_qr_token' => null]);

        $aforoActual = Asistencia::whereNull('fecha_hora_salida')
            ->whereDate('fecha_hora_entrada', $hoy)
            ->count();

        return response()->json([
            'success' => true,
            'accion' => 'entrada',
            'id_asistencia' => $asistencia->id_asistencia,
            'atleta' => trim($user->nombre.' '.$user->apellido),
            'ci' => $user->ci_nit,
            'plan' => $membresiaActiva->plan->nombre_plan ?? 'Plan Activo',
            'dias_restantes' => $membresiaActiva->diasRestantes(),
            'hora' => $ahora->format('H:i'),
            'aforo_actual' => $aforoActual,
            'mensaje' => 'Acceso concedido a '.$user->nombre.' '.$user->apellido,
        ]);
    }

    /**
     * Marca entrada o salida directamente desde el teléfono del cliente (1-Tap o escáner móvil).
     */
    public function marcarDesdeMovil(Request $request): JsonResponse|RedirectResponse
    {
        $user = auth()->user();
        $hoy = Carbon::today();
        $ahora = Carbon::now();

        Membresia::sincronizarEstadosVencidos();

        $asistenciaActiva = Asistencia::where('id_usuario', $user->id_usuario)
            ->whereNull('fecha_hora_salida')
            ->whereDate('fecha_hora_entrada', $hoy)
            ->latest('fecha_hora_entrada')
            ->first();

        // Si se envió código de puerta desde el escáner móvil, validarlo si viene presente
        if ($request->filled('codigo_puerta')) {
            $codigo = $this->extraerCodigoPuerta((string) $request->input('codigo_puerta'));
            if (! self::esCodigoPuertaValido($codigo)) {
                return $this->responderMovil($request, false, 'El código QR escaneado no corresponde al acceso de hoy. Escanea el QR del Kiosko en recepción.', 422);
            }
        }

        if ($asistenciaActiva) {
            $asistenciaActiva->update(['fecha_hora_salida' => $ahora]);
            $duracionMin = max(1, (int) $asistenciaActiva->fecha_hora_entrada->diffInMinutes($ahora));

            $asistenciasMes = Asistencia::where('id_usuario', $user->id_usuario)
                ->whereMonth('fecha_hora_entrada', $ahora->month)
                ->whereYear('fecha_hora_entrada', $ahora->year)
                ->count();

            $payload = [
                'success' => true,
                'accion' => 'salida',
                'en_sala' => false,
                'hora_salida' => $ahora->format('H:i'),
                'duracion_min' => $duracionMin,
                'asistencias_mes' => $asistenciasMes,
                'mensaje' => '¡Gran entrenamiento! Salida registrada a las '.$ahora->format('H:i').' ('.$duracionMin.' min).',
            ];

            if ($request->expectsJson()) {
                return response()->json($payload);
            }

            return redirect()->route('cliente.dashboard')->with('success', $payload['mensaje']);
        }

        // Registrar entrada: exige membresía vigente
        $membresiaActiva = $user->membresias()
            ->vigentesReales()
            ->with('plan')
            ->latest('fecha_fin')
            ->first();

        if (! $membresiaActiva) {
            return $this->responderMovil(
                $request,
                false,
                'Tu membresía está vencida o inactiva. Renueva tu plan para marcar tu entrada al gimnasio.',
                403
            );
        }

        $asistencia = Asistencia::create([
            'id_usuario' => $user->id_usuario,
            'fecha_hora_entrada' => $ahora,
            'fecha_hora_salida' => null,
        ]);

        $asistenciasMes = Asistencia::where('id_usuario', $user->id_usuario)
            ->whereMonth('fecha_hora_entrada', $ahora->month)
            ->whereYear('fecha_hora_entrada', $ahora->year)
            ->count();

        $payload = [
            'success' => true,
            'accion' => 'entrada',
            'en_sala' => true,
            'id_asistencia' => $asistencia->id_asistencia,
            'hora_entrada' => $ahora->format('H:i'),
            'entrada_iso' => $ahora->toIso8601String(),
            'plan' => $membresiaActiva->plan->nombre_plan ?? 'Plan Activo',
            'dias_restantes' => $membresiaActiva->diasRestantes(),
            'asistencias_mes' => $asistenciasMes,
            'mensaje' => '¡Entrada marcada con éxito a las '.$ahora->format('H:i').'! Bienvenido a sala.',
        ];

        if ($request->expectsJson()) {
            return response()->json($payload);
        }

        return redirect()->route('cliente.dashboard')->with('success', $payload['mensaje']);
    }

    /**
     * Enlace público/autenticado al escanear el QR de puerta desde la cámara nativa del teléfono.
     */
    public function accesoPuerta(Request $request): RedirectResponse
    {
        $codigo = (string) $request->query('code', '');

        if (! self::esCodigoPuertaValido($codigo)) {
            return redirect()->route(auth()->check() ? 'cliente.dashboard' : 'login')
                ->with('error', 'El QR de acceso de puerta expiró. Escanea el código actualizado en la pantalla de recepción.');
        }

        if (! auth()->check()) {
            session(['url.intended' => $request->fullUrl()]);

            return redirect()->route('login')
                ->with('success', 'Inicia sesión con tu cuenta de atleta para completar tu marca de entrada por QR.');
        }

        $request->merge(['codigo_puerta' => $codigo]);
        $respuesta = $this->marcarDesdeMovil($request);

        if ($respuesta instanceof RedirectResponse) {
            return $respuesta;
        }

        return redirect()->route('cliente.dashboard');
    }

    /**
     * Extrae el token si el escaneo provino de una URL o texto plano.
     */
    private function extraerTokenDeEntrada(string $entrada): string
    {
        if (str_contains($entrada, 'token=')) {
            parse_str((string) parse_url($entrada, PHP_URL_QUERY), $params);
            if (! empty($params['token'])) {
                return trim((string) $params['token']);
            }
        }

        return $entrada;
    }

    /**
     * Extrae el código de puerta si el escaneo móvil leyó la URL completa del QR de puerta.
     */
    private function extraerCodigoPuerta(string $entrada): string
    {
        $entrada = trim($entrada);
        if (str_contains($entrada, 'code=')) {
            parse_str((string) parse_url($entrada, PHP_URL_QUERY), $params);
            if (! empty($params['code'])) {
                return trim((string) $params['code']);
            }
        }

        return $entrada;
    }

    /**
     * Respuesta uniforme JSON o Redirect para operaciones móviles.
     */
    private function responderMovil(Request $request, bool $ok, string $mensaje, int $status = 200): JsonResponse|RedirectResponse
    {
        if ($request->expectsJson()) {
            return response()->json([
                'success' => $ok,
                $ok ? 'mensaje' : 'error' => $mensaje,
            ], $status);
        }

        return redirect()->route('cliente.dashboard')->with($ok ? 'success' : 'error', $mensaje);
    }
}
