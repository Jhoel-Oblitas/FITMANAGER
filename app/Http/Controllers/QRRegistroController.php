<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Plan;
use App\Models\Membresia;
use App\Models\Pago;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class QRRegistroController extends Controller
{
    /**
     * Muestra la vista pública de registro rápido activada por QR.
     */
    public function showRegistroForm(Request $request)
    {
        $planes = Plan::where('estado', 'Activo')->get();
        $planSeleccionado = $request->query('plan_id', 1);

        return view('public.registro_qr', compact('planes', 'planSeleccionado'));
    }

    /**
     * Procesa el formulario de autoregistro rápido escaneado por QR.
     */
    public function processRegistro(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios,email',
            'telefono' => 'nullable|string|max:20',
            'ci_nit' => 'nullable|string|max:30',
            'id_plan' => 'required|exists:planes,id_plan',
            'password' => 'required|string|min:4',
        ]);

        $rolCliente = Role::where('nombre_rol', 'CLIENTE')->first();
        $idRol = $rolCliente ? $rolCliente->id_rol : 4;

        // Crear atleta
        $usuario = Usuario::create([
            'id_rol' => $idRol,
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'email' => $request->email,
            'telefono' => $request->telefono ?? 'S/N',
            'ci_nit' => $request->ci_nit ?? 'CI-' . rand(1000000, 9999999),
            'password' => Hash::make($request->password),
            'estado' => 'Activo',
            'codigo_qr_token' => Str::random(32)
        ]);

        // Crear membresía activa inmediata
        $plan = Plan::findOrFail($request->id_plan);
        $membresia = Membresia::create([
            'id_usuario' => $usuario->id_usuario,
            'id_plan' => $plan->id_plan,
            'fecha_inicio' => now(),
            'fecha_fin' => now()->addDays($plan->duracion_dias),
            'estado_membresia' => 'Vigente'
        ]);

        // Iniciar sesión automáticamente
        auth()->login($usuario);

        return redirect()->route('cliente.dashboard')->with('success', '¡Registro completado con éxito! Tu membresía ' . $plan->nombre_plan . ' está activa.');
    }

    /**
     * Vista pública interactiva de cobro/depósito activada al escanear QR de pago.
     */
    public function showPagoQR(Request $request)
    {
        $monto = floatval($request->query('monto', 35.00));
        $concepto = $request->query('concepto', 'Abono / Renovación de Membresía');
        $idMembresia = $request->query('membresia_id');
        $codigoTransaccion = 'TX-' . strtoupper(Str::random(8));

        return view('public.pago_qr', compact('monto', 'concepto', 'idMembresia', 'codigoTransaccion'));
    }

    /**
     * Procesar pago/depósito simulado por QR
     */
    public function processPagoQR(Request $request)
    {
        $request->validate([
            'monto' => 'required|numeric|min:0.5',
            'metodo' => 'required|string',
            'nombre_titular' => 'required|string',
        ]);

        $idMembresia = $request->input('id_membresia');
        
        // Si no se proporcionó id_membresia específico, asociar a la última membresía activa o existente
        if (!$idMembresia) {
            $membresia = Membresia::latest('id_membresia')->first();
            $idMembresia = $membresia ? $membresia->id_membresia : null;
        }

        if ($idMembresia) {
            // Obtener algún recepcionista o admin para asociar la transacción
            $recepcionista = Usuario::whereHas('rol', fn($q) => $q->whereIn('nombre_rol', ['RECEPCION', 'ADMIN']))->first();
            $idRecepcionista = $recepcionista ? $recepcionista->id_usuario : 1;

            Pago::create([
                'id_membresia' => $idMembresia,
                'id_recepcionista' => $idRecepcionista,
                'monto' => $request->monto,
                'fecha_pago' => now(),
                'metodo_pago' => 'QR - ' . $request->metodo
            ]);
        }

        return response()->json([
            'status' => 'success',
            'mensaje' => '¡Pago de $' . number_format($request->monto, 2) . ' confirmado exitosamente!',
            'referencia' => 'FIT-' . rand(100000, 999999)
        ]);
    }
}
