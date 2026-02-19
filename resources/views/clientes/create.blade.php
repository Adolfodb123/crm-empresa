@extends('layouts.app')

@section('content')
@can('crear clientes')
<h1 class="text-2xl font-bold mb-6">Nuevo Cliente</h1>

@if ($errors->any())
    <div class="bg-red-100 text-red-800 px-4 py-3 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('clientes.store') }}" method="POST" enctype="multipart/form-data" class="space-y-5">
    @csrf

    <div>
        <label class="block font-semibold mb-1">Nombre</label>
        <input type="text" name="nombre" 
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Email</label>
        <input type="email" name="email" 
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Teléfono</label>
        <input type="text" name="telefono" 
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Dirección</label>
        <input type="text" name="direccion" 
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Foto del cliente</label>
        <input type="file" name="foto" 
               class="w-full border border-gray-300 rounded px-3 py-2 bg-white">
    </div>

    <div>
        <label class="block font-semibold mb-1">Documento PDF</label>
        <input type="file" name="documento" accept="application/pdf"
               class="w-full border border-gray-300 rounded px-3 py-2 bg-white">
    </div>

    <div class="flex gap-3">
        <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Guardar
        </button>

        <a href="{{ route('clientes.index') }}" 
           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Volver
        </a>
    </div>
</form>

@else
    <p class="text-red-600 font-semibold">No tienes permiso para crear clientes.</p>
@endcan
@endsection


