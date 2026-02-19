@extends('layouts.app')

@section('content')
<h1 class="text-2xl font-bold mb-6">Editar Factura</h1>

<form action="{{ route('facturas.update', $factura) }}" method="POST" class="space-y-5">
    @csrf
    @method('PATCH')

    <div>
        <label class="block font-semibold mb-1">Cliente</label>
        <select name="cliente_id"
                class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:ring focus:ring-blue-300">
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}" 
                    {{ $cliente->id == $factura->cliente_id ? 'selected' : '' }}>
                    {{ $cliente->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div>
        <label class="block font-semibold mb-1">Número</label>
        <input type="text" name="numero" value="{{ $factura->numero }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Fecha</label>
        <input type="date" name="fecha" value="{{ $factura->fecha }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Importe</label>
        <input type="number" step="0.01" name="importe" value="{{ $factura->importe }}"
               class="w-full border border-gray-300 rounded px-3 py-2 focus:ring focus:ring-blue-300">
    </div>

    <div>
        <label class="block font-semibold mb-1">Estado</label>
        <select name="estado"
                class="w-full border border-gray-300 rounded px-3 py-2 bg-white focus:ring focus:ring-blue-300">
            <option value="pendiente" {{ $factura->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="pagada" {{ $factura->estado == 'pagada' ? 'selected' : '' }}>Pagada</option>
            <option value="vencida" {{ $factura->estado == 'vencida' ? 'selected' : '' }}>Vencida</option>
        </select>
    </div>

    <div class="flex gap-3">
        <button class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
            Actualizar
        </button>

        <a href="{{ route('facturas.index') }}"
           class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600">
            Volver
        </a>
    </div>
</form>
@endsection

