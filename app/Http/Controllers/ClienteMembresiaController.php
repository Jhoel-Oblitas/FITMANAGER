<?php

namespace App\Http\Controllers;

use App\Models\Membresia;
use App\Models\Pago;
use App\Models\Plan;
use App\Models\Usuario;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ClienteMembresiaController extends Controller
{
    /**
     * Permite al cliente renovar su plan actual o activar/cambiar a un nuevo plan desde el móvil.
     */
    public function contratar(Request $request): JsonResponse|RedirectResponse
    {
        $request->validate([
            'id_plan' => 'required|exists:planes,id_plan',
            'metodo_pago' => 'required|in:QR,Transferencia',
        ]);

        $usuario = auth()->user();
        $plan = Plan::where('id_plan', $request->id_plan)
            ->where('estado', 'Activo')
            ->firstOrFail();

        $resultado = DB::transaction(function () use ($usuario, $plan, $request): array {
            Membresia::sincronizarEstadosVencidos();

            $hoy = Carbon::today();
            $membresiaVigente = $usuario->membresias()
                ->vigentesReales()
                ->latest('fecha_fin')
                ->first();

            $esRenovacion = false;

            if ($membresiaVigente && (int) $membresiaVigente->id_plan === (int) $plan->id_plan) {
                // Extender desde la fecha de vencimiento actual para no perder días restantes
                $fechaBase = Carbon::parse($membresiaVigente->fecha_fin)->isFuture()
                    ? Carbon::parse($membresiaVigente->fecha_fin)
                    : $hoy;

                $membresiaVigente->update([
                    'fecha_fin' => $fechaBase->copy()->addDays((int) $plan->duracion_dias)->toDateString(),
                    'estado_membresia' => 'Vigente',
                ]);

                $membresia = $membresiaVigente->fresh('plan');
                $esRenovacion = true;
            } else {
                // Si cambia de plan, cerrar la membresía anterior para evitar duplicados vigentes
                if ($membresiaVigente) {
                    $membresiaVigente->update(['estado_membresia' => 'Cancelada']);
                }

                $membresia = Membresia::create([
                    'id_usuario' => $usuario->id_usuario,
                    'id_plan' => $plan->id_plan,
                    'fecha_inicio' => $hoy->toDateString(),
                    'fecha_fin' => $hoy->copy()->addDays((int) $plan->duracion_dias)->toDateString(),
                    'estado_membresia' => 'Vigente',
                ])->load('plan');
            }

            $operador = Usuario::whereHas('rol', function ($q): void {
                $q->whereIn('nombre_rol', ['RECEPCION', 'RECEPCIONISTA', 'ADMIN', 'ADMINISTRADOR']);
            })->first();

            $pago = Pago::create([
                'id_membresia' => $membresia->id_membresia,
                'id_recepcionista' => $operador ? $operador->id_usuario : $usuario->id_usuario,
                'monto' => $plan->precio,
                'fecha_pago' => Carbon::now(),
                'metodo_pago' => $request->metodo_pago,
            ]);

            return [
                'membresia' => $membresia,
                'pago' => $pago,
                'es_renovacion' => $esRenovacion,
            ];
        });

        /** @var Membresia $membresia */
        $membresia = $resultado['membresia'];
        /** @var Pago $pago */
        $pago = $resultado['pago'];
        $comprobante = '#REC-'.str_pad((string) $pago->id_pago, 5, '0', STR_PAD_LEFT);

        $mensaje = $resultado['es_renovacion']
            ? '¡Membresía '.$plan->nombre_plan.' renovada por +'.$plan->duracion_dias.' días! Comprobante '.$comprobante.'.'
            : '¡Plan '.$plan->nombre_plan.' activado exitosamente! Tu pase QR ya está habilitado ('.$comprobante.').';

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'mensaje' => $mensaje,
                'comprobante' => $comprobante,
                'plan' => $plan->nombre_plan,
                'fecha_fin' => $membresia->fecha_fin?->format('d/m/Y'),
                'dias_restantes' => $membresia->diasRestantes(),
                'estado_membresia' => $membresia->estado_membresia,
            ]);
        }

        return redirect()->route('cliente.dashboard', ['#membresia'])->with('success', $mensaje);
    }
}
