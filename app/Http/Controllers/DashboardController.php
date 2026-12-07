<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\AccesoQRController;
use App\Models\Asistencia;
use App\Models\Maquina;
use App\Models\Membresia;
use App\Models\Pago;
use App\Models\Plan;
use App\Models\ProgresoEjercicio;
use App\Models\Rutina;
use App\Services\FirebaseService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function __construct(protected FirebaseService $firebase) {}

    /**
     * Dashboard Móvil del Atleta (Cliente).
     */
    public function cliente(): View
    {
        $user = auth()->user();
        $hoy = Carbon::today();

        Membresia::sincronizarEstadosVencidos();

        // Membresía activa real (o última registrada para mostrar estado)
        $membresia = $user->membresias()
            ->with('plan')
            ->vigentesReales()
            ->latest('fecha_fin')
            ->first();

        $ultimaMembresia = $membresia ?? $user->membresias()
            ->with('plan')
            ->latest('fecha_fin')
            ->first();

        $diasRestantes = $membresia ? $membresia->diasRestantes() : 0;
        $porcentajeMembresia = $membresia ? $membresia->porcentajeRestante() : 0;

        // Última rutina asignada al cliente
        $rutinaActiva = Rutina::with(['detalles.maquina', 'entrenador'])
            ->where('id_cliente', $user->id_usuario)
            ->latest('fecha_creacion')
            ->first();

        // Total entrenamientos este mes
        $asistenciasMes = Asistencia::where('id_usuario', $user->id_usuario)
            ->whereMonth('fecha_hora_entrada', Carbon::now()->month)
            ->whereYear('fecha_hora_entrada', Carbon::now()->year)
            ->count();

        // Asistencia hoy activa
        $asistenciaActiva = Asistencia::where('id_usuario', $user->id_usuario)
            ->whereNull('fecha_hora_salida')
            ->whereDate('fecha_hora_entrada', $hoy)
            ->latest('fecha_hora_entrada')
            ->first();

        // Historial reciente de visitas del atleta
        $historialAsistencias = Asistencia::where('id_usuario', $user->id_usuario)
            ->latest('fecha_hora_entrada')
            ->take(8)
            ->get();

        // Historial de pagos y comprobantes del atleta
        $membresiaIds = $user->membresias()->pluck('id_membresia');
        $pagosCliente = Pago::with('membresia.plan')
            ->whereIn('id_membresia', $membresiaIds)
            ->latest('fecha_pago')
            ->take(10)
            ->get();

        // Catálogo de planes activos para renovar/actualizar desde el teléfono
        $planes = Plan::where('estado', 'Activo')
            ->orderBy('precio')
            ->get();

        // Aforo en tiempo real del club para que el atleta sepa qué tan lleno está
        $aforoActual = Asistencia::whereNull('fecha_hora_salida')
            ->whereDate('fecha_hora_entrada', $hoy)
            ->count();
        $capacidadMaxima = 60;
        $porcentajeAforo = (int) min(100, round(($aforoActual / max(1, $capacidadMaxima)) * 100));

        // Estaciones operativas destacadas con imágenes reales
        $maquinasDestacadas = Maquina::where('estado', 'Operativa')->take(5)->get();

        // Ejercicios completados hoy por el atleta
        $progresosHoy = ProgresoEjercicio::where('id_usuario', $user->id_usuario)
            ->where('fecha_registro', $hoy->toDateString())
            ->where('estado', 'Completado')
            ->get();

        $completadosNombres = $progresosHoy->pluck('nombre_ejercicio')->toArray();

        $firebaseConfig = $this->firebase->getPublicConfig();

        return view('cliente.dashboard', compact(
            'user',
            'membresia',
            'ultimaMembresia',
            'diasRestantes',
            'porcentajeMembresia',
            'rutinaActiva',
            'asistenciasMes',
            'asistenciaActiva',
            'historialAsistencias',
            'pagosCliente',
            'planes',
            'aforoActual',
            'capacidadMaxima',
            'porcentajeAforo',
            'maquinasDestacadas',
            'progresosHoy',
            'completadosNombres',
            'firebaseConfig'
        ));
    }

    /**
     * Dashboard de Recepción y Administración.
     */
    public function recepcion(): View
    {
        $hoy = Carbon::today();

        Membresia::sincronizarEstadosVencidos();

        $asistenciasHoy = Asistencia::whereDate('fecha_hora_entrada', $hoy)->count();
        $aforoActual = Asistencia::whereNull('fecha_hora_salida')
            ->whereDate('fecha_hora_entrada', $hoy)
            ->count();

        $capacidadMaxima = 60;
        $porcentajeAforo = (int) min(100, round(($aforoActual / max(1, $capacidadMaxima)) * 100));

        $membresiasActivas = Membresia::vigentesReales()->count();

        $enSieteDias = (clone $hoy)->addDays(7)->toDateString();
        $membresiasPorVencer = Membresia::vigentesReales()
            ->whereBetween('fecha_fin', [$hoy->toDateString(), $enSieteDias])
            ->count();

        $accesosRecientes = Asistencia::with(['usuario.membresias.plan'])
            ->latest('fecha_hora_entrada')
            ->take(10)
            ->get();

        $planes = Plan::where('estado', 'Activo')->orderBy('precio')->get();

        $entrenamientosEnVivo = ProgresoEjercicio::with('usuario')
            ->where('fecha_registro', $hoy->toDateString())
            ->orderBy('updated_at', 'desc')
            ->take(10)
            ->get();

        $codigoPuertaDiario = AccesoQRController::generarCodigoPuertaDiario($hoy);
        $firebaseConfig = $this->firebase->getPublicConfig();

        return view('recepcion.dashboard', compact(
            'asistenciasHoy',
            'aforoActual',
            'capacidadMaxima',
            'porcentajeAforo',
            'membresiasActivas',
            'membresiasPorVencer',
            'accesosRecientes',
            'planes',
            'entrenamientosEnVivo',
            'codigoPuertaDiario',
            'firebaseConfig'
        ));
    }

    /**
     * Endpoint JSON ligero para refrescar indicadores de recepción en tiempo real.
     */
    public function estadoRecepcionVivo(): JsonResponse
    {
        $hoy = Carbon::today();
        Membresia::sincronizarEstadosVencidos();

        $aforoActual = Asistencia::whereNull('fecha_hora_salida')
            ->whereDate('fecha_hora_entrada', $hoy)
            ->count();
        $capacidadMaxima = 60;
        $asistenciasHoy = Asistencia::whereDate('fecha_hora_entrada', $hoy)->count();
        $membresiasActivas = Membresia::vigentesReales()->count();
        $membresiasPorVencer = Membresia::vigentesReales()
            ->whereBetween('fecha_fin', [$hoy->toDateString(), (clone $hoy)->addDays(7)->toDateString()])
            ->count();

        return response()->json([
            'success' => true,
            'aforo_actual' => $aforoActual,
            'capacidad_maxima' => $capacidadMaxima,
            'porcentaje_aforo' => (int) min(100, round(($aforoActual / max(1, $capacidadMaxima)) * 100)),
            'asistencias_hoy' => $asistenciasHoy,
            'membresias_activas' => $membresiasActivas,
            'membresias_por_vencer' => $membresiasPorVencer,
        ]);
    }
}
