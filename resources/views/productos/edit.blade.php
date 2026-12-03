@extends('layouts.app')

@section('titulo', 'Editar producto')

@section('contenido')
<h1>Editar producto</h1>

<form method="POST" action="{{ route('productos.update', $producto) }}" novalidate>
    @csrf
    @method('PUT')
    @include('productos._form')
    <div class="acciones">
        <button type="submit">Guardar cambios</button>
        <a href="{{ route('productos.show', $producto) }}">Cancelar</a>
    </div>
</form>
@endsection