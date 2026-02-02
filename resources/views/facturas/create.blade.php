@extends('layouts.app')

@section('content')
<h1>Nueva Factura</h1>

<form action="{{ route('facturas.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Cliente</label>
        <select name="cliente_id" class="form-control">
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}">{{ $cliente->nombre }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Número</label>
        <input type="text" name="numero" class="form-control">
    </div>

    <div class="mb-3">
        <label>Fecha</label>
        <input type="date" name="fecha" class="form-control">
    </div>

    <div class="mb-3">
        <label>Importe</label>
        <input type="number" step="0.01" name="importe" class="form-control">
    </div>

    <div class="mb-3">
        <label>Estado</label>
        <select name="estado" class="form-control">
            <option value="pendiente">Pendiente</option>
            <option value="pagada">Pagada</option>
            <option value="vencida">Vencida</option>
        </select>
    </div>

    <button class="btn btn-success">Guardar</button>
    <a href="{{ route('facturas.index') }}" class="btn btn-secondary">Volver</a>
</form>
@endsection
