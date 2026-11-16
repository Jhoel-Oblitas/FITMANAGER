<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\RecomendacionRutinaService;
use App\Models\Rutina;
use App\Models\DetalleRutinaEjercicio;
use App\Models\EvaluacionFisica;
use App\Models\Usuario;
use App\Models\Maquina;

class RutinaController extends Controller
{
    protected RecomendacionRutinaService $rutinaService;

    public function __construct(RecomendacionRutinaService $rutinaService)
    {
        $this->rutinaService = $rutinaService;
    }

    public function index()
    {
        $user = auth()->user();
        $rol = strtoupper($user->rol->nombre_rol ?? '');

        if ($rol === 'CLIENTE') {
            $rutinas = Rutina::with(['detalles.maquina', 'entrenador'])
                ->where('id_cliente', $user->id_usuario)
                ->latest('fecha_creacion')
                ->get();
        } else {
            $rutinas = Rutina::with(['cliente', 'entrenador', 'detalles.maquina'])
                ->latest('fecha_creacion')
                ->get();
        }

        $clientes = Usuario::whereHas('rol', fn($q) => $q->where('nombre_rol', 'CLIENTE'))->get();

        return view('rutinas.index', compact('rutinas', 'clientes'));
    }

    public function show($id)
    {
        $rutina = Rutina::with(['cliente', 'entrenador', 'detalles.maquina'])->findOrFail($id);
        return view('rutinas.show', compact('rutina'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_cliente' => 'required|exists:usuarios,id_usuario',
            'meta_corporal' => 'nullable|in:Hipertrofia,Pérdida de Peso,Resistencia,Mantenimiento',
        ]);

        $evaluacion = EvaluacionFisica::where('id_usuario', $request->id_cliente)->latest('fecha_registro')->first();

        // Si no tiene evaluación física, creamos una de partida coherente con el esquema de la base de datos
        if (!$evaluacion) {
            $evaluacion = EvaluacionFisica::create([
                'id_usuario' => $request->id_cliente,
                'peso_kg' => 70.0,
                'altura_cm' => 175,
                'porcentaje_grasa' => 18.0,
                'meta_corporal' => $request->meta_corporal ?? 'Hipertrofia',
                'fecha_registro' => now()->toDateString(),
            ]);
        } elseif ($request->filled('meta_corporal')) {
            $evaluacion->meta_corporal = $request->meta_corporal;
        }

        // Llamar al motor de recomendación inteligente
        $rutinaData = $this->rutinaService->generarRutina($evaluacion);

        if (!$rutinaData || empty($rutinaData['ejercicios'])) {
            return redirect()->back()->with('error', 'Error al generar la rutina personalizada.');
        }

        // Crear la Rutina Base
        $rutina = Rutina::create([
            'id_cliente' => $request->id_cliente,
            'id_entrenador' => auth()->id(),
            'objetivo' => $evaluacion->meta_corporal ?? ($rutinaData['objetivo'] ?? 'Hipertrofia'),
            'fecha_creacion' => now()->toDateString(),
        ]);

        // Insertar los ejercicios devueltos garantizando un id_maquina válido
        $defaultMaquina = Maquina::where('estado', 'Operativa')->first() ?? Maquina::first();
        $defaultMaquinaId = $defaultMaquina ? $defaultMaquina->id_maquina : 1;

        foreach ($rutinaData['ejercicios'] as $ejercicio) {
            DetalleRutinaEjercicio::create([
                'id_rutina' => $rutina->id_rutina,
                'id_maquina' => $ejercicio['id_maquina'] ?? $defaultMaquinaId,
                'nombre_ejercicio' => $ejercicio['nombre'],
                'series' => (int)($ejercicio['series'] ?? 3),
                'repeticiones' => (int)($ejercicio['repeticiones'] ?? 12),
                'descanso_segundos' => (int)($ejercicio['descanso_segundos'] ?? 60),
            ]);
        }

        return redirect()->route('rutinas.index')->with('success', '¡Rutina generada con Motor IA y asignada exitosamente!');
    }

    public function destroy($id)
    {
        $rutina = Rutina::findOrFail($id);
        $rutina->delete();

        return redirect()->route('rutinas.index')->with('success', 'Rutina de entrenamiento eliminada correctamente.');
    }
}
