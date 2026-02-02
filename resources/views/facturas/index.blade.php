@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h1>Facturas</h1>
    <a href="{{ route('facturas.create') }}" class="btn btn-primary">Nueva Factura</a>
</div>

@if(session('success'))
    <div class="alert alert-success">{{ session('success') }}</div>
@endif

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Número</th>
            <th>Cliente</th>
            <th>Fecha</th>
            <th>Importe</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($facturas as $factura)
        <tr>
            <td>{{ $factura->numero }}</td>
            <td>{{ $factura->cliente->nombre }}</td>
            <td>{{ $factura->fecha }}</td>
            <td>{{ $factura->importe }} €</td>
            <td>{{ $factura->estado }}</td>
            <td>
                <a href="{{ route('facturas.edit', $factura) }}" class="btn btn-warning btn-sm">Editar</a>

                <form action="{{ route('facturas.destroy', $factura) }}" method="POST" style="display:inline-block">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('¿Eliminar factura?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
