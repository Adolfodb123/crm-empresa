@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Editar Producto</h1>

@if ($errors->any())
    <div class="bg-red-100 text-red-800 px-4 py-3 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('productos.update', $producto) }}" method="POST" class="space-y-5">
    @csrf
    @method('PATCH')

    <div>
        <label class="block font-semibold mb-1">Nombre</label>
        <input type="text" name="nombre" value="{{ $producto->nombre }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Descripción</label>
        <textarea name="descripcion"
                  class="w-full border border-gray-300 rounded px-3 py-2 h-28 focus:ring focus:ring-blue-300">{{ $producto->descripcion }}</textarea>
    </div>

    <div>
        <label class="block font-semibold mb-1">Precio</label>
        <input type="number" step="0.01" name="precio" value="{{ $producto->precio }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Stock</label>
        <input type="number" name="stock" value="{{ $producto->stock }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div class="flex gap-3">
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Actualizar
        </button>

        <a href="{{ route('productos.index') }}"
           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Volver
        </a>
    </div>
</form>
@endsection

