@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Nuevo Empleado</h1>

@if ($errors->any())
    <div class="bg-red-100 text-red-800 px-4 py-3 rounded mb-4">
        <ul class="list-disc pl-5">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('empleados.store') }}" method="POST" class="space-y-5">
    @csrf

    <div>
        <label class="block font-semibold mb-1">Nombre</label>
        <input type="text" name="nombre"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Puesto</label>
        <input type="text" name="puesto"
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

    <div class="flex gap-3">
        <button class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">
            Guardar
        </button>

        <a href="{{ route('empleados.index') }}"
           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Volver
        </a>
    </div>
</form>
@endsection


