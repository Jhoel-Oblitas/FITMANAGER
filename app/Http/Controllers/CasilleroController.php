<?php

namespace App\Http\Controllers;

use App\Models\Casillero;
use App\Models\UsoCasillero;
use App\Models\Usuario;
use Illuminate\Http\Request;

class CasilleroController extends Controller
{
    public function index()
    {
        $casilleros = Casillero::with(['usoActivo.usuario'])->orderBy('numero')->get();
        $usuarios = Usuario::whereHas('rol', fn($q) => $q->where('nombre_rol', 'CLIENTE'))
            ->where('estado', 'Activo')
            ->orderBy('nombre')
            ->get();

        $totalCasilleros = $casilleros->count();
        $totalDisponibles = $casilleros->where('estado', 'Disponible')->count();
        $totalOcupados = $casilleros->where('estado', 'Ocupado')->count();
        $totalMantenimiento = $casilleros->where('estado', 'Mantenimiento')->count();

        return view('recepcion.casilleros.index', compact(
            'casilleros', 
            'usuarios', 
            'totalCasilleros', 
            'totalDisponibles', 
            'totalOcupados', 
            'totalMantenimiento'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero' => 'required|string|max:10|unique:casilleros,numero',
        ]);

        Casillero::create([
            'numero' => $request->numero,
            'estado' => 'Disponible',
        ]);

        return redirect()->route('casilleros.index')->with('success', "Casillero #{$request->numero} creado exitosamente.");
    }

    public function update(Request $request, $id)
    {
        $casillero = Casillero::findOrFail($id);

        $request->validate([
            'estado' => 'required|in:Disponible,Ocupado,Mantenimiento',
        ]);

        if ($request->estado === 'Disponible' && $casillero->estado === 'Ocupado') {
            $uso = UsoCasillero::where('id_casillero', $casillero->id_casillero)
                ->whereNull('fecha_hora_liberacion')
                ->first();

            if ($uso) {
                $uso->update(['fecha_hora_liberacion' => now()]);
            }
        }

        $casillero->update(['estado' => $request->estado]);

        return redirect()->route('casilleros.index')->with('success', "Estado de Casillero #{$casillero->numero} actualizado a {$request->estado}.");
    }

    public function asignar(Request $request, $id_casillero)
    {
        $casillero = Casillero::findOrFail($id_casillero);

        if ($casillero->estado !== 'Disponible') {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'El casillero no está disponible.'], 400);
            }
            return redirect()->back()->with('error', 'El casillero no está disponible.');
        }

        $id_usuario = $request->id_usuario ?? auth()->id();

        UsoCasillero::create([
            'id_casillero' => $casillero->id_casillero,
            'id_usuario' => $id_usuario,
            'fecha_hora_asignacion' => now()
        ]);

        $casillero->update(['estado' => 'Ocupado']);

        if ($request->wantsJson()) {
            return response()->json(['mensaje' => 'Casillero asignado correctamente.']);
        }

        $atleta = Usuario::find($id_usuario);
        $nombreAtleta = $atleta ? " al atleta {$atleta->nombre} {$atleta->apellido}" : "";

        return redirect()->back()->with('success', "Casillero #{$casillero->numero} asignado con éxito{$nombreAtleta}.");
    }

    public function liberar(Request $request, $id_casillero)
    {
        $casillero = Casillero::findOrFail($id_casillero);

        if ($casillero->estado !== 'Ocupado') {
            if ($request->wantsJson()) {
                return response()->json(['error' => 'El casillero no está ocupado.'], 400);
            }
            return redirect()->back()->with('error', 'El casillero no está ocupado.');
        }

        $uso = UsoCasillero::where('id_casillero', $casillero->id_casillero)
            ->whereNull('fecha_hora_liberacion')
            ->first();

        if ($uso) {
            $uso->update(['fecha_hora_liberacion' => now()]);
        }

        $casillero->update(['estado' => 'Disponible']);

        if ($request->wantsJson()) {
            return response()->json(['mensaje' => 'Casillero liberado correctamente.']);
        }

        return redirect()->back()->with('success', "Casillero #{$casillero->numero} liberado y listo para nuevo uso.");
    }

    public function destroy($id)
    {
        $casillero = Casillero::findOrFail($id);

        if ($casillero->estado === 'Ocupado') {
            return redirect()->back()->with('error', 'No puedes eliminar un casillero que actualmente está ocupado.');
        }

        $casillero->usos()->delete();
        $casillero->delete();

        return redirect()->route('casilleros.index')->with('success', "Casillero #{$casillero->numero} eliminado del sistema.");
    }
}
