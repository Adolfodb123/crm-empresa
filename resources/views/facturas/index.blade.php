@extends('layouts.app')

@section('content')
<div class="flex justify-between items-center mb-6">
    <h1 class="text-2xl font-bold">Facturas</h1>
    <a href="{{ route('facturas.create') }}" 
       class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">
        Nueva Factura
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
                <th class="px-4 py-2 border">Número</th>
                <th class="px-4 py-2 border">Cliente</th>
                <th class="px-4 py-2 border">Fecha</th>
                <th class="px-4 py-2 border">Importe</th>
                <th class="px-4 py-2 border">Estado</th>
                <th class="px-4 py-2 border">Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($facturas as $factura)
            <tr class="border">
                <td class="px-4 py-2 border">{{ $factura->numero }}</td>
                <td class="px-4 py-2 border">{{ $factura->cliente->nombre }}</td>
                <td class="px-4 py-2 border">{{ $factura->fecha }}</td>
                <td class="px-4 py-2 border">{{ $factura->importe }} €</td>
                <td class="px-4 py-2 border">{{ $factura->estado }}</td>
                <td class="px-4 py-2 border">
                    <a href="{{ route('facturas.edit', $factura) }}" 
                       class="text-yellow-600 hover:underline mr-3">
                        Editar
                    </a>

                    <form action="{{ route('facturas.destroy', $factura) }}" 
                          method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button class="text-red-600 hover:underline"
                                onclick="return confirm('¿Eliminar factura?')">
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

