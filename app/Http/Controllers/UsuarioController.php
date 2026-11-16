<?php

namespace App\Http\Controllers;

use App\Models\Usuario;
use App\Models\Role;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UsuarioController extends Controller
{
    public function index(Request $request)
    {
        $query = Usuario::with('rol');

        if ($request->filled('rol_id')) {
            $query->where('id_rol', $request->rol_id);
        }

        if ($request->filled('buscar')) {
            $b = $request->buscar;
            $query->where(function($q) use ($b) {
                $q->where('nombre', 'like', "%{$b}%")
                  ->orWhere('apellido', 'like', "%{$b}%")
                  ->orWhere('email', 'like', "%{$b}%")
                  ->orWhere('ci_nit', 'like', "%{$b}%");
            });
        }

        $usuarios = $query->latest('id_usuario')->get();
        $roles = Role::all();

        return view('admin.usuarios.index', compact('usuarios', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios,email',
            'id_rol' => 'required|exists:roles,id_rol',
            'ci_nit' => 'nullable|string|max:30',
            'telefono' => 'nullable|string|max:20',
            'password' => 'required|string|min:4'
        ]);

        Usuario::create([
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'email' => $request->email,
            'id_rol' => $request->id_rol,
            'ci_nit' => $request->ci_nit ?? 'CI-' . rand(1000000, 9999999),
            'telefono' => $request->telefono ?? 'S/N',
            'password' => Hash::make($request->password),
            'estado' => 'Activo'
        ]);

        return redirect()->route('usuarios.index')->with('success', 'Usuario registrado con éxito en el sistema.');
    }

    public function update(Request $request, $id)
    {
        $usuario = Usuario::findOrFail($id);

        $request->validate([
            'nombre' => 'required|string|max:100',
            'apellido' => 'required|string|max:100',
            'email' => 'required|email|unique:usuarios,email,' . $id . ',id_usuario',
            'id_rol' => 'required|exists:roles,id_rol',
            'ci_nit' => 'nullable|string|max:30',
            'telefono' => 'nullable|string|max:20',
            'estado' => 'required|in:Activo,Inactivo'
        ]);

        $data = [
            'nombre' => $request->nombre,
            'apellido' => $request->apellido,
            'email' => $request->email,
            'id_rol' => $request->id_rol,
            'ci_nit' => $request->ci_nit,
            'telefono' => $request->telefono,
            'estado' => $request->estado,
        ];

        if ($request->filled('password')) {
            $data['password'] = Hash::make($request->password);
        }

        $usuario->update($data);

        return redirect()->route('usuarios.index')->with('success', 'Datos del usuario actualizados correctamente.');
    }

    public function destroy($id)
    {
        $usuario = Usuario::findOrFail($id);
        if ($usuario->id_usuario === auth()->id()) {
            return redirect()->route('usuarios.index')->with('error', 'No puedes eliminar tu propia cuenta en sesión.');
        }

        $usuario->delete();
        return redirect()->route('usuarios.index')->with('success', 'Usuario eliminado del sistema.');
    }
}
