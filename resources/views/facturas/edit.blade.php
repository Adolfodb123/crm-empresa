@extends('layouts.app')

@section('content')
<h1>Editar Factura</h1>

<form action="{{ route('facturas.update', $factura) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Cliente</label>
        <select name="cliente_id" class="form-control">
            @foreach($clientes as $cliente)
                <option value="{{ $cliente->id }}" {{ $cliente->id == $factura->cliente_id ? 'selected' : '' }}>
                    {{ $cliente->nombre }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Número</label>
        <input type="text" name="numero" class="form-control" value="{{ $factura->numero }}">
    </div>

    <div class="mb-3">
        <label>Fecha</label>
        <input type="date" name="fecha" class="form-control" value="{{ $factura->fecha }}">
    </div>

    <div class="mb-3">
        <label>Importe</label>
        <input type="number" step="0.01" name="importe" class="form-control" value="{{ $factura->importe }}">
    </div>

    <div class="mb-3">
        <label>Estado</label>
        <select name="estado" class="form-control">
            <option value="pendiente" {{ $factura->estado == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="pagada" {{ $factura->estado == 'pagada' ? 'selected' : '' }}>Pagada</option>
            <option value="vencida" {{ $factura->estado == 'vencida' ? 'selected' : '' }}>Vencida</option>
        </select>
    </div>

    <button class="btn btn-primary">Actualizar</button>
    <a href="{{ route('facturas.index') }}" class="btn btn-secondary">Volver</a>
</form>
@endsection
