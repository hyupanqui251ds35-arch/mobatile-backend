@extends('layouts.app')

@section('titulo', 'Editar pedido #' . $pedido->id)

@section('contenido')
    <h1>Editar pedido #{{ $pedido->id }}</h1>

    <form method="POST" action="{{ route('pedidos.update', $pedido) }}" novalidate>
        @csrf
        @method('PUT')
        @include('pedidos._form')
        <div class="acciones">
            <button type="submit">Actualizar pedido</button>
            <a href="{{ route('pedidos.show', $pedido) }}">Cancelar</a>
        </div>
    </form>
@endsection