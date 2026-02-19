<?php

namespace App\Http\Controllers;

use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Http\Request;

class UserController extends Controller
{
    /**
     * Mostrar listado de usuarios.
     */
    public function index()
    {
        $usuarios = User::all();
        return view('usuarios.index', compact('usuarios'));
    }

    /**
     * Mostrar formulario para editar un usuario.
     */
    public function edit(User $usuario)
    {
        $roles = Role::all();
        return view('usuarios.edit', compact('usuario', 'roles'));
    }

    /**
     * Actualizar el rol del usuario.
     */
    public function update(Request $request, User $usuario)
    {
        // Validar que el rol venga en la petición
        $request->validate([
            'role' => 'required|string'
        ]);

        // Asignar el rol seleccionado
        $usuario->syncRoles([$request->role]);

        return redirect()->route('usuarios.index')
                         ->with('success', 'Rol actualizado correctamente');
    }

    /**
     * No usaremos create, store, show ni destroy por ahora.
     */
    public function create() {}
    public function store(Request $request) {}
    public function show(User $usuario) {}
    public function destroy(User $usuario) {}
}

