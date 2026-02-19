<?php

namespace App\Http\Controllers;

use App\Models\Cliente;
use Illuminate\Http\Request;

class ClienteController extends Controller
{
    public function index()
    {
        $clientes = Cliente::paginate(10);
        return view('clientes.index', compact('clientes'));
    }

    public function create()
    {
        return view('clientes.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email|unique:clientes,email',
            'telefono' => 'nullable',
            'direccion' => 'nullable',
            'foto' => 'nullable|image|max:2048'
        ]);

        $data = $request->all();

        // Guardar imagen si se sube
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')->store('clientes', 'public');
        }

        if ($request->hasFile('documento')) {
            $data['documento'] = $request->file('documento')->store('documentos', 'public');
        }


        Cliente::create($data);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente creado correctamente.');
    }

    public function edit(Cliente $cliente)
    {
        return view('clientes.edit', compact('cliente'));
    }

    public function update(Request $request, Cliente $cliente)
    {
        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email|unique:clientes,email,' . $cliente->id,
            'telefono' => 'nullable',
            'direccion' => 'nullable',
            'foto' => 'nullable|image|max:2048'
        ]);

        $data = $request->all();

        // Si se sube una nueva foto
        if ($request->hasFile('foto')) {

            // Borrar la foto anterior si existe
            if ($cliente->foto && file_exists(storage_path('app/public/' . $cliente->foto))) {
                unlink(storage_path('app/public/' . $cliente->foto));
            }

            // Guardar la nueva
            $data['foto'] = $request->file('foto')->store('clientes', 'public');
        }

        if ($request->hasFile('documento')) {

            if ($cliente->documento && file_exists(storage_path('app/public/' . $cliente->documento))) {
                unlink(storage_path('app/public/' . $cliente->documento));
            }

            $data['documento'] = $request->file('documento')->store('documentos', 'public');
        }


        $cliente->update($data);

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente actualizado correctamente.');
    }

    public function destroy(Cliente $cliente)
    {
        // Borrar la foto asociada si existe
        if ($cliente->foto && file_exists(storage_path('app/public/' . $cliente->foto))) {
            unlink(storage_path('app/public/' . $cliente->foto));
        }

        $cliente->delete();

        return redirect()->route('clientes.index')
            ->with('success', 'Cliente eliminado correctamente.');
    }
}

