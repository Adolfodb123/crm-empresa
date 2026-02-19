@extends('layouts.app')

@section('content')
@can('editar clientes')
<h1 class="text-2xl font-bold mb-6">Editar Cliente</h1>

@if ($errors->any())
    <div class="bg-red-100 text-red-800 px-4 py-3 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('clientes.update', $cliente) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
    @csrf
    @method('PATCH')

    <div>
        <label class="block font-semibold mb-1">Nombre</label>
        <input type="text" name="nombre" value="{{ $cliente->nombre }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Email</label>
        <input type="email" name="email" value="{{ $cliente->email }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Teléfono</label>
        <input type="text" name="telefono" value="{{ $cliente->telefono }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Dirección</label>
        <input type="text" name="direccion" value="{{ $cliente->direccion }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Foto del cliente</label>
        <input type="file" name="foto"
               class="w-full border border-gray-300 rounded px-3 py-2 bg-white">

        @if($cliente->foto)
            <div class="mt-3">
                <p class="font-semibold">Foto actual:</p>
                <img src="{{ asset('storage/' . $cliente->foto) }}" 
                     class="border rounded mt-1" width="120">
            </div>
        @endif
    </div>

    <!-- NUEVO: CAMPO PARA PDF -->
    <div>
        <label class="block font-semibold mb-1">Documento PDF</label>
        <input type="file" name="documento" accept="application/pdf"
               class="w-full border border-gray-300 rounded px-3 py-2 bg-white">

        @if($cliente->documento)
            <div class="mt-3">
                <p class="font-semibold">PDF actual:</p>
                <a href="{{ asset('storage/' . $cliente->documento) }}" 
                   target="_blank" 
                   class="text-blue-600 underline">
                    Ver PDF
                </a>

                <!-- Botón para eliminar PDF -->
                <div class="mt-2">
                    <label class="inline-flex items-center">
                        <input type="checkbox" name="eliminar_pdf" value="1" class="mr-2">
                        <span class="text-red-600 font-semibold">Eliminar PDF</span>
                    </label>
                </div>
            </div>
        @endif
    </div>

    <div class="flex gap-3">
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Actualizar
        </button>

        <a href="{{ route('clientes.index') }}" 
           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Volver
        </a>
    </div>
</form>

@else
    <p class="text-red-600 font-semibold">No tienes permiso para editar clientes.</p>
@endcan
@endsection




