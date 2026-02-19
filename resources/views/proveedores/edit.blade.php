@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Editar Proveedor</h1>

@if ($errors->any())
    <div class="bg-red-100 text-red-800 px-4 py-3 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('proveedores.update', $proveedor) }}" method="POST" class="space-y-5">
    @csrf
    @method('PATCH')

    <div>
        <label class="block font-semibold mb-1">Nombre</label>
        <input type="text" name="nombre" value="{{ $proveedor->nombre }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Email</label>
        <input type="email" name="email" value="{{ $proveedor->email }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Teléfono</label>
        <input type="text" name="telefono" value="{{ $proveedor->telefono }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Dirección</label>
        <input type="text" name="direccion" value="{{ $proveedor->direccion }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div class="flex gap-3">
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Actualizar
        </button>

        <a href="{{ route('proveedores.index') }}"
           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Volver
        </a>
    </div>
</form>
@endsection

