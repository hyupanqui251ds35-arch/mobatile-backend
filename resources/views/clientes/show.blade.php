@extends('layouts.app')

@section('titulo', 'Ficha del cliente')

@section('contenido')
<hgroup>
    <h1>{{ $cliente->nombres }}</h1>
    <p>DNI {{ $cliente->dni }} • {{ $cliente->ciudad }}</p>
</hgroup>

<article>
    <p><strong>Celular:</strong> {{ $cliente->telefono }}</p>
    <p><strong>Ciudad de entrega:</strong> {{ $cliente->ciudad }}</p>
</article>

<h2>Últimos pedidos</h2>
@forelse ($pedidos as $pedido)
    <p>
        Pedido #{{ $pedido->id }} — {{ $pedido->created_at->format('d/m/Y') }} —
        Canal: {{ strtoupper($pedido->canal_venta) }} —
        Total: S/ {{ number_format($pedido->total, 2) }} ({{ $pedido->estado }})
    </p>
@empty
    <p>Este cliente no tiene pedidos registrados.</p>
@endforelse

<div class="acciones">
    @if (auth()->user()->tieneRol('administrador', 'ventas'))
        <a href="{{ route('clientes.edit', $cliente) }}" role="button">Editar</a>
    @endif

    @if (auth()->user()->tieneRol('administrador'))
        <form method="POST" action="{{ route('clientes.destroy', $cliente) }}"
              onsubmit="return confirm('¿Eliminar a este cliente?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="secondary">Eliminar</button>
        </form>
    @endif

    <a href="{{ route('clientes.index') }}">Volver al listado</a>
</div>
@endsection