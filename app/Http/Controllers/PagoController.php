<?php

namespace App\Http\Controllers;

use App\Models\Membresia;
use App\Models\Pago;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PagoController extends Controller
{
    public function index(Request $request)
    {
        $query = Pago::with(['membresia.usuario', 'membresia.plan', 'recepcionista'])->latest('fecha_pago');

        if ($request->filled('metodo')) {
            $query->where('metodo_pago', 'like', "%{$request->metodo}%");
        }

        if ($request->filled('fecha')) {
            $query->whereDate('fecha_pago', $request->fecha);
        }

        if ($request->filled('buscar')) {
            $b = $request->buscar;
            $query->whereHas('membresia.usuario', function ($q) use ($b) {
                $q->where('nombre', 'like', "%{$b}%")
                    ->orWhere('apellido', 'like', "%{$b}%")
                    ->orWhere('email', 'like', "%{$b}%");
            });
        }

        $pagos = $query->paginate(15);
        $membresias = Membresia::with(['usuario', 'plan'])->where('estado_membresia', 'Vigente')->get();

        $totalRecaudado = Pago::sum('monto');
        $totalHoy = Pago::whereDate('fecha_pago', Carbon::today())->sum('monto');
        $totalEfectivo = Pago::where('metodo_pago', 'like', '%Efectivo%')->sum('monto');
        $totalDigital = Pago::where('metodo_pago', 'not like', '%Efectivo%')->sum('monto');

        return view('recepcion.pagos.index', compact(
            'pagos',
            'membresias',
            'totalRecaudado',
            'totalHoy',
            'totalEfectivo',
            'totalDigital'
        ));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_membresia' => 'required|exists:membresias,id_membresia',
            'monto' => 'required|numeric|min:0.5',
            'metodo_pago' => 'required|in:Efectivo,Transferencia,QR',
        ]);

        Pago::create([
            'id_membresia' => $request->id_membresia,
            'id_recepcionista' => auth()->id(),
            'monto' => $request->monto,
            'fecha_pago' => Carbon::now(),
            'metodo_pago' => $request->metodo_pago,
        ]);

        return redirect()->route('pagos.index')->with('success', 'Pago de $'.number_format($request->monto, 2).' registrado exitosamente.');
    }

    public function destroy($id)
    {
        $pago = Pago::findOrFail($id);
        $pago->delete();

        return redirect()->route('pagos.index')->with('success', 'Registro de pago cancelado.');
    }
}
