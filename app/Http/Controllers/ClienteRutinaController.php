<?php

namespace App\Http\Controllers;

use App\Models\ProgresoEjercicio;
use App\Models\Rutina;
use App\Models\DetalleRutinaEjercicio;
use App\Services\FirebaseService;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class ClienteRutinaController extends Controller
{
    protected FirebaseService $firebase;

    public function __construct(FirebaseService $firebase)
    {
        $this->firebase = $firebase;
    }

    /**
     * Registra o actualiza la finalización de un ejercicio en tiempo real.
     */
    public function completarEjercicio(Request $request)
    {
        $request->validate([
            'nombre_ejercicio' => 'required|string|max:150',
            'id_rutina' => 'nullable|integer',
            'id_detalle_ejercicio' => 'nullable|integer',
            'series_completadas' => 'nullable|integer|min:1',
            'repeticiones_logradas' => 'nullable|integer|min:1',
            'peso_utilizado_kg' => 'nullable|numeric|min:0',
        ]);

        $usuario = auth()->user();
        $hoy = Carbon::today()->toDateString();

        // Registrar o actualizar progreso del ejercicio de hoy
        $progreso = ProgresoEjercicio::updateOrCreate(
            [
                'id_usuario' => $usuario->id_usuario,
                'nombre_ejercicio' => $request->nombre_ejercicio,
                'fecha_registro' => $hoy,
            ],
            [
                'id_rutina' => $request->id_rutina,
                'id_detalle_ejercicio' => $request->id_detalle_ejercicio,
                'series_completadas' => $request->series_completadas ?? 3,
                'repeticiones_logradas' => $request->repeticiones_logradas ?? 12,
                'peso_utilizado_kg' => $request->peso_utilizado_kg,
                'estado' => 'Completado',
            ]
        );

        // Calcular porcentaje de la rutina del día
        $totalEjercicios = 1;
        if ($request->id_rutina) {
            $rutina = Rutina::with('detalles')->find($request->id_rutina);
            if ($rutina && $rutina->detalles->count() > 0) {
                $totalEjercicios = $rutina->detalles->count();
            }
        }

        $completadosHoy = ProgresoEjercicio::where('id_usuario', $usuario->id_usuario)
            ->where('fecha_registro', $hoy)
            ->where('estado', 'Completado')
            ->count();

        $porcentaje = min(100, round(($completadosHoy / max(1, $totalEjercicios)) * 100));

        // Enviar a Firebase en tiempo real
        $this->firebase->pushProgresoEjercicio([
            'id_progreso' => $progreso->id_progreso,
            'id_usuario' => $usuario->id_usuario,
            'atleta' => $usuario->nombre . ' ' . $usuario->apellido,
            'ejercicio' => $progreso->nombre_ejercicio,
            'series' => $progreso->series_completadas,
            'repeticiones' => $progreso->repeticiones_logradas,
            'peso_kg' => $progreso->peso_utilizado_kg,
            'porcentaje_rutina' => $porcentaje,
            'estado' => 'Completado',
            'hora' => Carbon::now()->format('H:i:s'),
        ]);

        return response()->json([
            'success' => true,
            'message' => '¡Ejercicio "' . $progreso->nombre_ejercicio . '" registrado en tiempo real!',
            'progreso' => $progreso,
            'total_completados' => $completadosHoy,
            'total_ejercicios' => $totalEjercicios,
            'porcentaje' => $porcentaje,
        ]);
    }

    /**
     * Desmarca un ejercicio si el atleta lo desactiva.
     */
    public function desmarcarEjercicio(Request $request)
    {
        $request->validate([
            'nombre_ejercicio' => 'required|string',
            'id_rutina' => 'nullable|integer',
        ]);

        $usuario = auth()->user();
        $hoy = Carbon::today()->toDateString();

        ProgresoEjercicio::where('id_usuario', $usuario->id_usuario)
            ->where('nombre_ejercicio', $request->nombre_ejercicio)
            ->where('fecha_registro', $hoy)
            ->delete();

        $totalEjercicios = 1;
        if ($request->id_rutina) {
            $rutina = Rutina::with('detalles')->find($request->id_rutina);
            if ($rutina && $rutina->detalles->count() > 0) {
                $totalEjercicios = $rutina->detalles->count();
            }
        }

        $completadosHoy = ProgresoEjercicio::where('id_usuario', $usuario->id_usuario)
            ->where('fecha_registro', $hoy)
            ->where('estado', 'Completado')
            ->count();

        $porcentaje = min(100, round(($completadosHoy / max(1, $totalEjercicios)) * 100));

        return response()->json([
            'success' => true,
            'message' => 'Ejercicio desmarcado.',
            'total_completados' => $completadosHoy,
            'total_ejercicios' => $totalEjercicios,
            'porcentaje' => $porcentaje,
        ]);
    }

    /**
     * Retorna los ejercicios completados hoy por el atleta autenticado.
     */
    public function progresoHoy(Request $request)
    {
        $usuario = auth()->user();
        $hoy = Carbon::today()->toDateString();

        $progresos = ProgresoEjercicio::where('id_usuario', $usuario->id_usuario)
            ->where('fecha_registro', $hoy)
            ->get();

        return response()->json([
            'success' => true,
            'completados' => $progresos->pluck('nombre_ejercicio'),
            'detalles' => $progresos,
        ]);
    }

    /**
     * Retorna los atletas con entrenamientos activos hoy (para Recepción y Entrenadores).
     */
    public function entrenamientosEnVivo()
    {
        $hoy = Carbon::today()->toDateString();

        $recientes = ProgresoEjercicio::with('usuario')
            ->where('fecha_registro', $hoy)
            ->orderBy('updated_at', 'desc')
            ->take(15)
            ->get()
            ->map(function ($p) {
                return [
                    'id_progreso' => $p->id_progreso,
                    'atleta' => ($p->usuario->nombre ?? 'Atleta') . ' ' . ($p->usuario->apellido ?? ''),
                    'ejercicio' => $p->nombre_ejercicio,
                    'series' => $p->series_completadas,
                    'reps' => $p->repeticiones_logradas,
                    'peso_kg' => $p->peso_utilizado_kg,
                    'hora' => $p->updated_at->format('H:i'),
                    'hace' => $p->updated_at->diffForHumans(),
                ];
            });

        return response()->json([
            'success' => true,
            'entrenamientos' => $recientes,
        ]);
    }
}
