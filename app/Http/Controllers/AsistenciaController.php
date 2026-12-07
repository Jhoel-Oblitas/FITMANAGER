<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Auth\AccesoQRController;
use App\Models\Asistencia;
use App\Models\Membresia;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AsistenciaController extends Controller
{
    public function index(Request $request)
    {
        $hoy = Carbon::today();
        Membresia::sincronizarEstadosVencidos();

        // Asistencias activas (sin salida marcada)
        $aforoActual = Asistencia::whereNull('fecha_hora_salida')
            ->whereDate('fecha_hora_entrada', $hoy)
            ->count();

        $capacidadMaxima = 60; // Aforo de diseño del gimnasio
        $porcentajeAforo = min(100, round(($aforoActual / $capacidadMaxima) * 100));

        // Total asistencias hoy
        $totalHoy = Asistencia::whereDate('fecha_hora_entrada', $hoy)->count();

        // Atletas adentro actualmente
        $atletasAdentro = Asistencia::with('usuario')
            ->whereNull('fecha_hora_salida')
            ->whereDate('fecha_hora_entrada', $hoy)
            ->latest('fecha_hora_entrada')
            ->get();

        // Historial completo reciente
        $query = Asistencia::with('usuario')->latest('fecha_hora_entrada');

        if ($request->filled('buscar')) {
            $buscar = $request->buscar;
            $query->whereHas('usuario', function ($q) use ($buscar) {
                $q->where('nombre', 'like', "%{$buscar}%")
                    ->orWhere('apellido', 'like', "%{$buscar}%")
                    ->orWhere('email', 'like', "%{$buscar}%");
            });
        }

        if ($request->filled('fecha')) {
            $query->whereDate('fecha_hora_entrada', $request->fecha);
        }

        $asistencias = $query->paginate(15);

        // Clientes para registrar entrada manual
        $clientes = Usuario::whereHas('rol', function ($q) {
            $q->where('nombre_rol', 'CLIENTE');
        })->get();

        $codigoPuertaDiario = AccesoQRController::generarCodigoPuertaDiario($hoy);

        return view('recepcion.asistencias.index', compact(
            'aforoActual',
            'capacidadMaxima',
            'porcentajeAforo',
            'totalHoy',
            'atletasAdentro',
            'asistencias',
            'clientes',
            'codigoPuertaDiario'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_usuario' => 'required|exists:usuarios,id_usuario',
        ]);

        // Verificar si ya tiene una asistencia activa sin marcar salida hoy
        $activa = Asistencia::where('id_usuario', $request->id_usuario)
            ->whereNull('fecha_hora_salida')
            ->whereDate('fecha_hora_entrada', Carbon::today())
            ->first();

        if ($activa) {
            return back()->with('error', 'El atleta ya tiene una sesión activa en el gimnasio.');
        }

        Asistencia::create([
            'id_usuario' => $request->id_usuario,
            'fecha_hora_entrada' => Carbon::now(),
            'fecha_hora_salida' => null,
        ]);

        return back()->with('success', '¡Acceso y asistencia registrados correctamente!');
    }

    public function registrarSalida($id)
    {
        $asistencia = Asistencia::findOrFail($id);
        $asistencia->update([
            'fecha_hora_salida' => Carbon::now(),
        ]);

        return back()->with('success', 'Salida del atleta registrada con éxito.');
    }

    public function destroy($id)
    {
        $asistencia = Asistencia::findOrFail($id);
        $asistencia->delete();

        return back()->with('success', 'Registro de asistencia eliminado.');
    }
}
