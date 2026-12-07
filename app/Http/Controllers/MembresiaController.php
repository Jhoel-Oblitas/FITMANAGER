<?php

namespace App\Http\Controllers;

use App\Models\Membresia;
use App\Models\Pago;
use App\Models\Plan;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MembresiaController extends Controller
{
    public function index(Request $request): View
    {
        Membresia::sincronizarEstadosVencidos();

        $query = Membresia::with(['usuario', 'plan']);

        if ($request->filled('estado')) {
            $query->where('estado_membresia', $request->estado);
        }

        if ($request->filled('buscar')) {
            $b = $request->buscar;
            $query->whereHas('usuario', function ($q) use ($b): void {
                $q->where('nombre', 'like', "%{$b}%")
                    ->orWhere('apellido', 'like', "%{$b}%")
                    ->orWhere('email', 'like', "%{$b}%")
                    ->orWhere('ci_nit', 'like', "%{$b}%");
            });
        }

        $membresias = $query->latest('fecha_inicio')->get();
        $planes = Plan::where('estado', 'Activo')->get();
        $usuarios = Usuario::whereHas('rol', fn ($q) => $q->where('nombre_rol', 'CLIENTE'))
            ->where('estado', 'Activo')
            ->orderBy('nombre')
            ->get();

        $totalVigentes = Membresia::vigentesReales()->count();
        $totalVencidas = Membresia::where('estado_membresia', 'Vencida')->count();
        $totalCanceladas = Membresia::where('estado_membresia', 'Cancelada')->count();

        return view('recepcion.membresias.index', compact(
            'membresias',
            'planes',
            'usuarios',
            'totalVigentes',
            'totalVencidas',
            'totalCanceladas'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'id_usuario' => 'required|exists:usuarios,id_usuario',
            'id_plan' => 'required|exists:planes,id_plan',
            'fecha_inicio' => 'nullable|date',
            'registrar_pago' => 'nullable|boolean',
            'metodo_pago' => 'nullable|in:Efectivo,Transferencia,QR',
        ]);

        $plan = Plan::findOrFail($request->id_plan);
        $fechaInicio = $request->filled('fecha_inicio') ? Carbon::parse($request->fecha_inicio) : Carbon::today();
        $fechaFin = (clone $fechaInicio)->addDays((int) $plan->duracion_dias);

        DB::transaction(function () use ($request, $plan, $fechaInicio, $fechaFin): void {
            Membresia::sincronizarEstadosVencidos();

            // Cancelar cualquier membresía vigente anterior del mismo atleta para mantener una única suscripción activa
            Membresia::where('id_usuario', $request->id_usuario)
                ->where('estado_membresia', 'Vigente')
                ->update(['estado_membresia' => 'Cancelada']);

            $membresia = Membresia::create([
                'id_usuario' => $request->id_usuario,
                'id_plan' => $plan->id_plan,
                'fecha_inicio' => $fechaInicio->toDateString(),
                'fecha_fin' => $fechaFin->toDateString(),
                'estado_membresia' => 'Vigente',
            ]);

            if ($request->boolean('registrar_pago')) {
                Pago::create([
                    'id_membresia' => $membresia->id_membresia,
                    'id_recepcionista' => auth()->id(),
                    'monto' => $plan->precio,
                    'fecha_pago' => Carbon::now(),
                    'metodo_pago' => $request->metodo_pago ?? 'Efectivo',
                ]);
            }
        });

        return redirect()->route('membresias.index')->with('success', 'Membresía asignada y activada exitosamente.');
    }

    /**
     * Renovación express en 1 clic con extensión de vigencia y cobro automático opcional.
     */
    public function renovar(Request $request, int $id): RedirectResponse
    {
        $membresia = Membresia::with('plan')->findOrFail($id);

        $request->validate([
            'dias' => 'nullable|integer|min:1|max:730',
            'registrar_pago' => 'nullable|boolean',
            'metodo_pago' => 'nullable|in:Efectivo,Transferencia,QR',
        ]);

        $dias = (int) ($request->input('dias') ?: ($membresia->plan->duracion_dias ?? 30));
        $hoy = Carbon::today();
        $fechaBase = ($membresia->fecha_fin && Carbon::parse($membresia->fecha_fin)->isFuture())
            ? Carbon::parse($membresia->fecha_fin)
            : $hoy;

        DB::transaction(function () use ($membresia, $request, $dias, $fechaBase): void {
            $membresia->update([
                'fecha_fin' => $fechaBase->copy()->addDays($dias)->toDateString(),
                'estado_membresia' => 'Vigente',
            ]);

            if ($request->boolean('registrar_pago', true) && $membresia->plan) {
                Pago::create([
                    'id_membresia' => $membresia->id_membresia,
                    'id_recepcionista' => auth()->id(),
                    'monto' => $membresia->plan->precio,
                    'fecha_pago' => Carbon::now(),
                    'metodo_pago' => $request->metodo_pago ?? 'Efectivo',
                ]);
            }
        });

        return redirect()->route('membresias.index')
            ->with('success', 'Membresía #'.str_pad((string) $id, 4, '0', STR_PAD_LEFT).' renovada por +'.$dias.' días exitosamente.');
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $membresia = Membresia::findOrFail($id);

        $request->validate([
            'estado_membresia' => 'required|in:Vigente,Vencida,Cancelada',
            'fecha_inicio' => 'nullable|date',
            'fecha_fin' => 'nullable|date',
        ]);

        $data = ['estado_membresia' => $request->estado_membresia];
        if ($request->filled('fecha_inicio')) {
            $data['fecha_inicio'] = $request->fecha_inicio;
        }
        if ($request->filled('fecha_fin')) {
            $data['fecha_fin'] = $request->fecha_fin;
        }

        $membresia->update($data);

        return redirect()->route('membresias.index')->with('success', 'Membresía #'.str_pad((string) $id, 4, '0', STR_PAD_LEFT).' actualizada correctamente.');
    }

    public function destroy($id): RedirectResponse
    {
        $membresia = Membresia::findOrFail($id);
        $membresia->pagos()->delete();
        $membresia->delete();

        return redirect()->route('membresias.index')->with('success', 'Membresía eliminada del registro.');
    }
}
