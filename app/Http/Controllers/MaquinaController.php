<?php

namespace App\Http\Controllers;

use App\Models\Maquina;
use App\Models\HistorialMantenimiento;
use Illuminate\Http\Request;

class MaquinaController extends Controller
{
    public function index()
    {
        $maquinas = Maquina::with('mantenimientos')->get();
        $totalOperativas = $maquinas->where('estado', 'Operativa')->count();
        $totalMantenimiento = $maquinas->where('estado', 'En Mantenimiento')->count();
        $zonas = $maquinas->pluck('zona_gimnasio')->unique();

        return view('admin.maquinas.index', compact('maquinas', 'totalOperativas', 'totalMantenimiento', 'zonas'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre_maquina' => 'required|string|max:100',
            'zona_gimnasio' => 'required|string|max:50',
            'tiempo_maximo_uso_min' => 'required|integer|min:5|max:180',
            'estado' => 'required|in:Operativa,En Mantenimiento'
        ]);

        Maquina::create($request->all());

        return redirect()->route('maquinas.index')->with('success', 'Máquina deportiva agregada exitosamente.');
    }

    public function update(Request $request, $id)
    {
        $maquina = Maquina::findOrFail($id);

        $request->validate([
            'nombre_maquina' => 'required|string|max:100',
            'zona_gimnasio' => 'required|string|max:50',
            'tiempo_maximo_uso_min' => 'required|integer|min:5|max:180',
            'estado' => 'required|in:Operativa,En Mantenimiento'
        ]);

        $maquina->update($request->all());

        return redirect()->route('maquinas.index')->with('success', 'Máquina #' . $id . ' actualizada correctamente.');
    }

    public function destroy($id)
    {
        $maquina = Maquina::findOrFail($id);
        $maquina->delete();

        return redirect()->route('maquinas.index')->with('success', 'Máquina eliminada del inventario.');
    }

    public function cambiarEstado(Request $request, $id)
    {
        $maquina = Maquina::findOrFail($id);
        $nuevoEstado = $maquina->estado === 'Operativa' ? 'En Mantenimiento' : 'Operativa';
        $maquina->update(['estado' => $nuevoEstado]);

        if ($nuevoEstado === 'En Mantenimiento') {
            HistorialMantenimiento::create([
                'id_maquina' => $maquina->id_maquina,
                'fecha_inicio' => now()->toDateString(),
                'descripcion_falla' => 'Pase a revisión técnica preventiva solicitado desde panel',
                'costo' => 0.00
            ]);
        } else {
            // Si regresa a Operativa, resolver el último mantenimiento abierto
            $mantenimientoAbierto = HistorialMantenimiento::where('id_maquina', $maquina->id_maquina)
                ->whereNull('fecha_resolucion')
                ->latest('id_mantenimiento')
                ->first();

            if ($mantenimientoAbierto) {
                $mantenimientoAbierto->update(['fecha_resolucion' => now()->toDateString()]);
            }
        }

        return redirect()->route('maquinas.index')->with('success', "Estado de {$maquina->nombre_maquina} cambiado a {$nuevoEstado}.");
    }
}
