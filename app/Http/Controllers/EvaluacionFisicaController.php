<?php

namespace App\Http\Controllers;

use App\Models\EvaluacionFisica;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Http\Request;

class EvaluacionFisicaController extends Controller
{
    public function index(Request $request)
    {
        $query = EvaluacionFisica::with('usuario')->latest('fecha_registro');

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->whereHas('usuario', function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                  ->orWhere('apellido', 'like', "%{$buscar}%");
            });
        }

        $evaluaciones = $query->paginate(12);

        // Métricas
        $totalEvaluaciones = EvaluacionFisica::count();
        $promedioGrasa = round(EvaluacionFisica::avg('porcentaje_grasa') ?? 0, 1);
        $promedioPeso = round(EvaluacionFisica::avg('peso_kg') ?? 0, 1);

        // Atletas disponibles
        $atletas = Usuario::whereHas('rol', function ($q) {
            $q->where('nombre_rol', 'CLIENTE');
        })->get();

        return view('admin.evaluaciones.index', compact(
            'evaluaciones',
            'totalEvaluaciones',
            'promedioGrasa',
            'promedioPeso',
            'atletas'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'peso_kg' => 'required|numeric|min:20|max:300',
            'altura_cm' => 'required|numeric|min:100|max:250',
            'porcentaje_grasa' => 'nullable|numeric|min:2|max:60',
            'meta_corporal' => 'required|string|max:100',
            'fecha_registro' => 'required|date',
        ]);

        EvaluacionFisica::create([
            'id_usuario' => $request->id_usuario,
            'peso_kg' => $request->peso_kg,
            'altura_cm' => $request->altura_cm,
            'porcentaje_grasa' => $request->porcentaje_grasa,
            'meta_corporal' => $request->meta_corporal,
            'fecha_registro' => $request->fecha_registro,
        ]);

        return back()->with('success', '¡Evaluación física y antropométrica registrada con éxito!');
    }

    public function destroy($id)
    {
        $evaluacion = EvaluacionFisica::findOrFail($id);
        $evaluacion->delete();

        return back()->with('success', 'Evaluación física eliminada correctamente.');
    }
}
