<?php

namespace App\Http\Controllers;

use App\Models\Asistencia;
use App\Models\Membresia;
use App\Models\Rutina;
use App\Models\ProgresoEjercicio;
use App\Models\Plan;
use App\Services\FirebaseService;
use Carbon\Carbon;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    protected FirebaseService $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    /**
     * Dashboard del Atleta (Cliente).
     */
    public function cliente()
    {
        $user = auth()->user();
        $hoy = Carbon::today();
        
        // Membresía activa
        $membresia = $user->membresias()
            ->with('plan')
            ->where('estado_membresia', 'Vigente')
            ->latest('fecha_fin')
            ->first();

        $diasRestantes = 0;
        if ($membresia && $membresia->fecha_fin) {
            $fin = Carbon::parse($membresia->fecha_fin);
            $diasRestantes = $fin->isPast() ? 0 : $hoy->diffInDays($fin, false);
            if ($diasRestantes < 0) {
                $diasRestantes = 0;
            }
        }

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
            ->first();

        // Ejercicios completados hoy por el atleta
        $progresosHoy = ProgresoEjercicio::where('id_usuario', $user->id_usuario)
            ->where('fecha_registro', $hoy->toDateString())
            ->where('estado', 'Completado')
            ->get();

        $completadosNombres = $progresosHoy->pluck('nombre_ejercicio')->toArray();

        // Configuración pública de Firebase para escucha en tiempo real
        $firebaseConfig = $this->firebase->getPublicConfig();

        return view('cliente.dashboard', compact(
            'user', 
            'membresia', 
            'diasRestantes', 
            'rutinaActiva', 
            'asistenciasMes',
            'asistenciaActiva',
            'progresosHoy',
            'completadosNombres',
            'firebaseConfig'
        ));
    }

    /**
     * Dashboard de Recepción y Administración.
     */
    public function recepcion()
    {
        $hoy = Carbon::today();

        // 1. Estadísticas en tiempo real
        $asistenciasHoy = Asistencia::whereDate('fecha_hora_entrada', $hoy)->count();
        $aforoActual = Asistencia::whereNull('fecha_hora_salida')
            ->whereDate('fecha_hora_entrada', $hoy)
            ->count();

        $capacidadMaxima = 60;
        $porcentajeAforo = min(100, round(($aforoActual / max(1, $capacidadMaxima)) * 100));

        $membresiasActivas = Membresia::where('estado_membresia', 'Vigente')->count();

        $enSieteDias = (clone $hoy)->addDays(7)->toDateString();
        $membresiasPorVencer = Membresia::where('estado_membresia', 'Vigente')
            ->whereBetween('fecha_fin', [$hoy->toDateString(), $enSieteDias])
            ->count();

        // 2. Accesos recientes reales desde la base de datos
        $accesosRecientes = Asistencia::with(['usuario.membresias.plan'])
            ->latest('fecha_hora_entrada')
            ->take(8)
            ->get();

        $planes = Plan::where('estado', 'Activo')->get();

        // 3. Entrenamientos en vivo (progreso de ejercicios de hoy en tiempo real)
        $entrenamientosEnVivo = ProgresoEjercicio::with('usuario')
            ->where('fecha_registro', $hoy->toDateString())
            ->orderBy('updated_at', 'desc')
            ->take(10)
            ->get();

        // Configuración pública de Firebase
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
            'firebaseConfig'
        ));
    }
}
