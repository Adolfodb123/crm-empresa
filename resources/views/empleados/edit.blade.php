@extends('layouts.app')

@section('content')
<h1>Editar Empleado</h1>

@if ($errors->any())
    <div class="alert alert-danger">
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<form action="{{ route('empleados.update', $empleado) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="nombre" class="form-control" value="{{ $empleado->nombre }}">
    </div>

    <div class="mb-3">
        <label>Puesto</label>
        <input type="text" name="puesto" class="form-control" value="{{ $empleado->puesto }}">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control" value="{{ $empleado->email }}">
    </div>

    <div class="mb-3">
        <label>Teléfono</label>
        <input type="text" name="telefono" class="form-control" value="{{ $empleado->telefono }}">
    </div>

    <button class="btn btn-primary">Actualizar</button>
    <a href="{{ route('empleados.index') }}" class="btn btn-secondary">Volver</a>
</form>
@endsection
