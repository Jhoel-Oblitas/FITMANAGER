<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use Illuminate\Http\Request;

class PlanController extends Controller
{
    public function index()
    {
        $planes = Plan::withCount('membresias')->get();
        return view('admin.planes.index', compact('planes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_plan' => 'required|string|max:100',
            'duracion_dias' => 'required|integer|min:1',
            'precio' => 'required|numeric|min:0',
            'estado' => 'required|in:Activo,Inactivo'
        ]);

        Plan::create($request->all());

        return redirect()->route('planes.index')->with('success', 'Nuevo plan comercial creado con éxito.');
    }

    public function update(Request $request, $id)
    {
        $plan = Plan::findOrFail($id);

        $request->validate([
            'nombre_plan' => 'required|string|max:100',
            'duracion_dias' => 'required|integer|min:1',
            'precio' => 'required|numeric|min:0',
            'estado' => 'required|in:Activo,Inactivo'
        ]);

        $plan->update($request->all());

        return redirect()->route('planes.index')->with('success', 'Plan comercial actualizado.');
    }

    public function destroy($id)
    {
        $plan = Plan::findOrFail($id);
        if ($plan->membresias()->count() > 0) {
            $plan->update(['estado' => 'Inactivo']);
            return redirect()->route('planes.index')->with('success', 'El plan tiene membresías asociadas; ha sido marcado como Inactivo.');
        }

        $plan->delete();
        return redirect()->route('planes.index')->with('success', 'Plan comercial eliminado.');
    }
}
