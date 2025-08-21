@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detalle Cliente</h1>
    <ul class="list-group">
        <li class="list-group-item"><strong>Nombre:</strong> {{ $cliente->nombreCompleto }}</li>
        <li class="list-group-item"><strong>Identificación:</strong> {{ $cliente->identificacion }}</li>
        <li class="list-group-item"><strong>Teléfono:</strong> {{ $cliente->telefono }}</li>
        <li class="list-group-item"><strong>Correo:</strong> {{ $cliente->correo }}</li>
        <li class="list-group-item"><strong>Dirección:</strong> {{ $cliente->direccion }}</li>
        <li class="list-group-item"><strong>Fecha Registro:</strong> {{ $cliente->fechaRegistro }}</li>
    </ul>
    <a href="{{ route('clientes.index') }}" class="btn btn-secondary mt-3">Volver</a>
</div>
@endsection
