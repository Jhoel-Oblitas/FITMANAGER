<?php

namespace App\Http\Controllers;

use App\Models\Membresia;
use App\Models\Pago;
use App\Models\Plan;
use App\Models\Role;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\View\View;

class QRRegistroController extends Controller
{
    /**
     * Muestra la vista pública de registro rápido activada por QR.
     */
    public function showRegistroForm(Request $request): View
    {
        $planes = Plan::where('estado', 'Activo')->get();
        $planSeleccionado = $request->query('plan_id', $planes->first()?->id_plan ?? 1);

        return view('public.registro_qr', compact('planes', 'planSeleccionado'));
    }

    /**
     * Procesa el formulario de autoregistro rápido escaneado por QR.
     */
    public function processRegistro(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre' => 'required|string|max:50',
            'apellido' => 'required|string|max:50',
            'email' => 'required|email|max:100|unique:usuarios,email',
            'telefono' => 'nullable|string|max:20',
            'ci_nit' => 'nullable|string|max:20|unique:usuarios,ci_nit',
            'id_plan' => 'required|exists:planes,id_plan',
            'metodo_pago' => 'nullable|in:QR,Transferencia,Efectivo',
            'password' => 'required|string|min:4',
        ]);

        $rolCliente = Role::where('nombre_rol', 'CLIENTE')->first();
        $idRol = $rolCliente ? $rolCliente->id_rol : 4;
        $plan = Plan::findOrFail($request->id_plan);

        $ciNit = trim((string) $request->ci_nit);
        if ($ciNit === '') {
            do {
                $ciNit = 'CI-'.random_int(1000000, 9999999);
            } while (Usuario::where('ci_nit', $ciNit)->exists());
        }

        $usuario = DB::transaction(function () use ($request, $idRol, $ciNit, $plan): Usuario {
            $usuario = Usuario::create([
                'id_rol' => $idRol,
                'nombre' => trim($request->nombre),
                'apellido' => trim($request->apellido),
                'email' => trim($request->email),
                'telefono' => $request->telefono ?: 'S/N',
                'ci_nit' => $ciNit,
                'password' => Hash::make($request->password),
                'estado' => 'Activo',
                'codigo_qr_token' => 'FMQR-'.Str::random(36),
            ]);

            $hoy = Carbon::today();
            $membresia = Membresia::create([
                'id_usuario' => $usuario->id_usuario,
                'id_plan' => $plan->id_plan,
                'fecha_inicio' => $hoy->toDateString(),
                'fecha_fin' => $hoy->copy()->addDays((int) $plan->duracion_dias)->toDateString(),
                'estado_membresia' => 'Vigente',
            ]);

            $operador = Usuario::whereHas('rol', function ($q): void {
                $q->whereIn('nombre_rol', ['RECEPCION', 'RECEPCIONISTA', 'ADMIN', 'ADMINISTRADOR']);
            })->first();

            Pago::create([
                'id_membresia' => $membresia->id_membresia,
                'id_recepcionista' => $operador ? $operador->id_usuario : $usuario->id_usuario,
                'monto' => $plan->precio,
                'fecha_pago' => Carbon::now(),
                'metodo_pago' => $request->input('metodo_pago', 'QR'),
            ]);

            return $usuario;
        });

        auth()->login($usuario);
        $request->session()->regenerate();

        return redirect()->route('cliente.dashboard')
            ->with('success', '¡Bienvenido a FitManager! Tu membresía '.$plan->nombre_plan.' está activa por '.$plan->duracion_dias.' días.');
    }

    /**
     * Vista pública interactiva de cobro/depósito activada al escanear QR de pago.
     */
    public function showPagoQR(Request $request): View
    {
        $planId = $request->query('plan_id');
        $planSeleccionado = $planId ? Plan::where('id_plan', $planId)->where('estado', 'Activo')->first() : null;

        $monto = $planSeleccionado
            ? (float) $planSeleccionado->precio
            : (float) $request->query('monto', 35.00);

        $concepto = $planSeleccionado
            ? 'Activación / Renovación: '.$planSeleccionado->nombre_plan
            : (string) $request->query('concepto', 'Abono / Renovación de Membresía');

        $idMembresia = $request->query('membresia_id');
        if (! $idMembresia && auth()->check()) {
            $idMembresia = auth()->user()->membresias()->latest('id_membresia')->value('id_membresia');
        }

        $codigoTransaccion = 'TX-'.strtoupper(Str::random(8));
        $planes = Plan::where('estado', 'Activo')->get();

        return view('public.pago_qr', compact(
            'monto',
            'concepto',
            'idMembresia',
            'planSeleccionado',
            'planes',
            'codigoTransaccion'
        ));
    }

    /**
     * Procesar pago/depósito por QR respetando el ENUM de PostgreSQL (Efectivo, Transferencia, QR)
     * y activando/extendiendo automáticamente la membresía cuando corresponde.
     */
    public function processPagoQR(Request $request): JsonResponse
    {
        $request->validate([
            'monto' => 'required|numeric|min:0.5',
            'metodo' => 'required|string|max:50',
            'nombre_titular' => 'required|string|max:120',
            'id_membresia' => 'nullable|integer|exists:membresias,id_membresia',
            'id_plan' => 'nullable|integer|exists:planes,id_plan',
        ]);

        // Normalizar método al ENUM exacto soportado por Supabase PostgreSQL
        $metodoNormalizado = match (true) {
            str_contains(strtolower($request->metodo), 'transfer') => 'Transferencia',
            str_contains(strtolower($request->metodo), 'efectivo') => 'Efectivo',
            default => 'QR',
        };

        $pago = DB::transaction(function () use ($request, $metodoNormalizado): ?Pago {
            Membresia::sincronizarEstadosVencidos();

            $idMembresia = $request->input('id_membresia');
            $plan = $request->filled('id_plan') ? Plan::find($request->input('id_plan')) : null;
            $membresia = $idMembresia ? Membresia::with('plan')->find($idMembresia) : null;

            // Si el atleta está autenticado y seleccionó un plan, renovar o activar membresía
            if (auth()->check() && $plan) {
                $usuario = auth()->user();
                $hoy = Carbon::today();
                $vigente = $usuario->membresias()->vigentesReales()->latest('fecha_fin')->first();

                if ($vigente && (int) $vigente->id_plan === (int) $plan->id_plan) {
                    $base = Carbon::parse($vigente->fecha_fin)->isFuture() ? Carbon::parse($vigente->fecha_fin) : $hoy;
                    $vigente->update([
                        'fecha_fin' => $base->copy()->addDays((int) $plan->duracion_dias)->toDateString(),
                        'estado_membresia' => 'Vigente',
                    ]);
                    $membresia = $vigente;
                } else {
                    if ($vigente) {
                        $vigente->update(['estado_membresia' => 'Cancelada']);
                    }
                    $membresia = Membresia::create([
                        'id_usuario' => $usuario->id_usuario,
                        'id_plan' => $plan->id_plan,
                        'fecha_inicio' => $hoy->toDateString(),
                        'fecha_fin' => $hoy->copy()->addDays((int) $plan->duracion_dias)->toDateString(),
                        'estado_membresia' => 'Vigente',
                    ]);
                }
            } elseif ($membresia && $membresia->estado_membresia !== 'Vigente') {
                // Si se abona a una membresía vencida, reactivarla por la duración de su plan
                $dias = (int) ($membresia->plan->duracion_dias ?? 30);
                $membresia->update([
                    'fecha_inicio' => Carbon::today()->toDateString(),
                    'fecha_fin' => Carbon::today()->addDays($dias)->toDateString(),
                    'estado_membresia' => 'Vigente',
                ]);
            }

            if (! $membresia) {
                $membresia = Membresia::latest('id_membresia')->first();
            }

            if (! $membresia) {
                return null;
            }

            $recepcionista = Usuario::whereHas('rol', function ($q): void {
                $q->whereIn('nombre_rol', ['RECEPCION', 'RECEPCIONISTA', 'ADMIN', 'ADMINISTRADOR']);
            })->first();

            $idRecepcionista = $recepcionista ? $recepcionista->id_usuario : $membresia->id_usuario;

            return Pago::create([
                'id_membresia' => $membresia->id_membresia,
                'id_recepcionista' => $idRecepcionista,
                'monto' => $request->monto,
                'fecha_pago' => Carbon::now(),
                'metodo_pago' => $metodoNormalizado,
            ]);
        });

        $referencia = $pago
            ? '#REC-'.str_pad((string) $pago->id_pago, 5, '0', STR_PAD_LEFT)
            : 'FIT-'.random_int(100000, 999999);

        return response()->json([
            'status' => 'success',
            'mensaje' => '¡Pago de $'.number_format((float) $request->monto, 2).' acreditado exitosamente! Tu suscripción ha sido actualizada.',
            'referencia' => $referencia,
            'metodo_registrado' => $metodoNormalizado,
        ]);
    }
}
