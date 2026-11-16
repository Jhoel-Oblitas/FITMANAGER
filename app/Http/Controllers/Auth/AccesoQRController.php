<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class AccesoQRController extends Controller
{
    /**
     * Cliente genera un código QR temporal si su membresía es vigente.
     */
    public function generar(Request $request)
    {
        $user = auth()->user();
        
        // Verificar si tiene una membresía vigente
        $membresiaActiva = $user->membresias()->where('estado_membresia', 'Vigente')->first();

        if (!$membresiaActiva) {
            return response()->json(['error' => 'No tienes una membresía vigente.'], 403);
        }

        // Generar un token único y actualizar el usuario
        $token = Str::random(40);
        $user->update(['codigo_qr_token' => $token]);

        return response()->json([
            'token' => $token,
            'mensaje' => 'QR generado exitosamente.'
        ]);
    }

    /**
     * Recepción/Sistema valida el QR
     */
    public function validar(Request $request)
    {
        $request->validate(['token' => 'required|string']);

        $user = \App\Models\Usuario::where('codigo_qr_token', $request->token)->first();

        if (!$user) {
            return response()->json(['error' => 'Código QR inválido.'], 404);
        }

        // Registrar asistencia (entrada)
        \App\Models\Asistencia::create([
            'id_usuario' => $user->id_usuario,
            'fecha_hora_entrada' => now(),
        ]);

        // Invalidar el QR para un solo uso
        $user->update(['codigo_qr_token' => null]);

        return response()->json([
            'mensaje' => 'Acceso concedido a ' . $user->nombre . ' ' . $user->apellido
        ]);
    }
}
