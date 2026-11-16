<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        $user = auth()->user();
        $userRole = strtoupper(trim($user->rol->nombre_rol ?? ''));

        // Normalize roles parameter to uppercase, splitting comma-separated strings if any
        $allowedRoles = [];
        foreach ($roles as $r) {
            foreach (explode(',', $r) as $subRole) {
                $allowedRoles[] = strtoupper(trim($subRole));
            }
        }

        // Allow ADMIN to access any role-restricted section
        if ($userRole === 'ADMIN' || $userRole === 'ADMINISTRADOR' || in_array($userRole, $allowedRoles) || $user->id_rol == 1) {
            return $next($request);
        }

        abort(403, 'No tienes permisos suficientes para acceder a esta sección.');
    }
}
