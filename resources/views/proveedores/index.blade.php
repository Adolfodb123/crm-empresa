@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Proveedores</h1>
    <a href="{{ route('proveedores.create') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Nuevo Proveedor
    </a>
</div>

@if(session('success'))
    <div class="bg-green-100 text-green-800 px-4 py-2 rounded mb-4">
        {{ session('success') }}
    </div>
@endif

<div class="overflow-x-auto bg-white shadow rounded-lg">
    <table class="min-w-full border border-gray-300">
        <thead class="bg-gray-100">
            <tr>
                <th class="px-4 py-2 border">ID</th>
                <th class="px-4 py-2 border">Nombre</th>
                <th class="px-4 py-2 border">Email</th>
                <th class="px-4 py-2 border">Teléfono</th>
                <th class="px-4 py-2 border">Dirección</th>
                <th class="px-4 py-2 border">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($proveedores as $proveedor)
            <tr class="border">
                <td class="px-4 py-2 border">{{ $proveedor->id }}</td>
                <td class="px-4 py-2 border">{{ $proveedor->nombre }}</td>
                <td class="px-4 py-2 border">{{ $proveedor->email }}</td>
                <td class="px-4 py-2 border">{{ $proveedor->telefono }}</td>
                <td class="px-4 py-2 border">{{ $proveedor->direccion }}</td>
                <td class="px-4 py-2 border">
                    <a href="{{ route('proveedores.edit', $proveedor) }}" 
                       class="text-yellow-600 hover:underline mr-3">
                        Editar
                    </a>

                    <form action="{{ route('proveedores.destroy', $proveedor) }}" 
                          method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline"
                                onclick="return confirm('¿Eliminar proveedor?')">
                            Eliminar
                        </button>
                    </form>
                </td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection

