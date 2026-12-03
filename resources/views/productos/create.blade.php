@extends('layouts.app')

@section('titulo', 'Registrar producto')

@section('contenido')
<h1>Registrar producto</h1>

<form method="POST" action="{{ route('productos.store') }}" novalidate>
    @csrf
    @include('productos._form')
    <div class="acciones">
        <button type="submit">Guardar</button>
        <a href="{{ route('productos.index') }}">Cancelar</a>
    </div>
</form>
@endsection