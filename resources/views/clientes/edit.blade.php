@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Editar Cliente</h1>
    <form action="{{ route('clientes.update', $cliente) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label>Nombre Completo</label>
            <input type="text" name="nombreCompleto" class="form-control" value="{{ old('nombreCompleto', $cliente->nombreCompleto) }}">
            @error('nombreCompleto') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Identificación</label>
            <input type="text" name="identificacion" class="form-control" value="{{ old('identificacion', $cliente->identificacion) }}">
            @error('identificacion') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Teléfono</label>
            <input type="text" name="telefono" class="form-control" value="{{ old('telefono', $cliente->telefono) }}">
            @error('telefono') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Correo</label>
            <input type="email" name="correo" class="form-control" value="{{ old('correo', $cliente->correo) }}">
            @error('correo') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label>Dirección</label>
            <input type="text" name="direccion" class="form-control" value="{{ old('direccion', $cliente->direccion) }}">
            @error('direccion') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button class="btn btn-success">Actualizar</button>
        <a href="{{ route('clientes.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection
