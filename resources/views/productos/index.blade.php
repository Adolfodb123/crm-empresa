@extends('layouts.app')

@section('content')
<div class="max-w-5xl mx-auto">

    <div class="flex justify-between items-center mb-6">
        <h1 class="text-2xl font-bold">Productos</h1>
        <a href="{{ route('productos.create') }}" 
           class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Nuevo Producto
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
                    <th class="px-4 py-2 border">Descripción</th>
                    <th class="px-4 py-2 border">Precio</th>
                    <th class="px-4 py-2 border">Stock</th>
                    <th class="px-4 py-2 border">Acciones</th>
                </tr>
            </thead>
            <tbody>
                @foreach($productos as $producto)
                <tr class="border">
                    <td class="px-4 py-2 border">{{ $producto->id }}</td>
                    <td class="px-4 py-2 border">{{ $producto->nombre }}</td>
                    <td class="px-4 py-2 border">{{ $producto->descripcion }}</td>
                    <td class="px-4 py-2 border">{{ $producto->precio }}</td>
                    <td class="px-4 py-2 border">{{ $producto->stock }}</td>
                    <td class="px-4 py-2 border">
                        <a href="{{ route('productos.edit', $producto) }}" 
                           class="text-yellow-600 hover:underline mr-3">
                            Editar
                        </a>

                        <form action="{{ route('productos.destroy', $producto) }}" 
                              method="POST" class="inline">
                            @csrf
                            @method('DELETE')
                            <button class="text-red-600 hover:underline"
                                    onclick="return confirm('¿Eliminar producto?')">
                                Eliminar
                            </button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>
@endsection



