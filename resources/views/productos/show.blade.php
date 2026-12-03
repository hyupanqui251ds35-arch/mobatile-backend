@extends('layouts.app')

@section('titulo', 'Ficha del producto')

@section('contenido')
<hgroup>
    <h1>{{ $producto->nombre }} ({{ $producto->presentacion }})</h1>
    <p>
        SKU: <code>{{ $producto->codigo }}</code> •
        {{ \App\Models\Producto::CATEGORIAS[$producto->categoria] ?? $producto->categoria }} •
        <x-estado :activo="$producto->activo" />
    </p>
</hgroup>

<article>
    <p><strong>Precio unitario:</strong> S/ {{ number_format($producto->precio, 2) }}</p>
    <p><strong>Stock actual:</strong> {{ $producto->stock }} unidades</p>
</article>

<h2>Últimos pedidos con este producto</h2>
@forelse ($ventasRecientes as $detalle)
    <p>
        Pedido #{{ $detalle->pedido_id }} —
        Cliente: {{ $detalle->pedido->cliente->nombres }} —
        Cantidad: {{ $detalle->cantidad }} unid. (S/ {{ number_format($detalle->subtotal, 2) }})
    </p>
@empty
    <p>Este producto aún no tiene ventas registradas.</p>
@endforelse

<div class="acciones">
    @if (auth()->user()->tieneRol('administrador'))
        <a href="{{ route('productos.edit', $producto) }}" role="button">Editar</a>

        <form method="POST" action="{{ route('productos.estado', $producto) }}"
              onsubmit="return confirm('¿Cambiar el estado de este producto?')">
            @csrf
            @method('PATCH')
            <button type="submit" class="secondary">
                {{ $producto->activo ? 'Desactivar' : 'Activar' }}
            </button>
        </form>
    @endif

    <a href="{{ route('productos.index') }}">Volver al listado</a>
</div>
@endsection