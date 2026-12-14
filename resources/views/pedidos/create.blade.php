@extends('layouts.app')

@section('titulo', 'Nuevo pedido')

@section('contenido')
    <h1>Registrar nuevo pedido</h1>
    <p>El stock del producto seleccionado se descontará automáticamente al confirmar el registro.</p>

    <form method="POST" action="{{ route('pedidos.store') }}" novalidate>
        @csrf
        @include('pedidos._form')
        <div class="acciones">
            <button type="submit">Registrar pedido</button>
            <a href="{{ route('pedidos.index') }}">Cancelar</a>
        </div>
    </form>
@endsection