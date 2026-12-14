@extends('layouts.app')

@section('titulo', 'Pedido #' . $pedido->id)

@section('contenido')
    <h1>Pedido #{{ $pedido->id }}
        <small>{{ $pedido->created_at->format('d/m/Y H:i') }}</small>
    </h1>

    <p><x-estado-pedido :estado="$pedido->estado" /></p>

    <div class="grid">
        <article>
            <header><strong>Datos del cliente y venta</strong></header>
            <dl>
                <dt>Cliente</dt>
                <dd><a href="{{ route('clientes.show', $pedido->cliente) }}">{{ $pedido->cliente->nombres }}</a> · DNI {{ $pedido->cliente->dni }}</dd>
                <dt>Canal de venta</dt>
                <dd>{{ ucfirst($pedido->canal_venta) }}</dd>
                <dt>Registrado por</dt>
                <dd>{{ $pedido->vendedor?->name ?? 'Sistema' }}</dd>
            </dl>
        </article>

        <article>
            <header><strong>Logística de entrega</strong></header>
            @if ($pedido->despacho)
                <dl>
                    <dt>Modalidad</dt>
                    <dd>{{ $pedido->despacho->modalidad === 'cusco_local' ? 'Entrega Local en Cusco' : 'Encomienda Nacional' }}</dd>
                    <dt>Repartidor asignado</dt>
                    <dd>{{ $pedido->despacho->repartidor?->name ?? 'Sin asignar' }}</dd>
                    @if ($pedido->despacho->modalidad === 'cusco_local')
                        <dt>Punto de encuentro</dt>
                        <dd>{{ $pedido->despacho->punto_encuentro }}</dd>
                        <dt>Fecha y hora programada</dt>
                        <dd>{{ $pedido->despacho->fecha_hora_entrega?->format('d/m/Y H:i') }}</dd>
                    @else
                        <dt>Agencia / Destino</dt>
                        <dd>{{ $pedido->despacho->agencia }} — {{ $pedido->despacho->destino }}</dd>
                    @endif
                </dl>
            @endif
        </article>
    </div>

    <table>
        <thead>
            <tr>
                <th>Producto</th>
                <th>Cantidad</th>
                <th>Precio unit.</th>
                <th>Subtotal</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($pedido->detalles as $det)
                <tr>
                    <td>{{ $det->producto->sku }} — {{ $det->producto->nombre }}</td>
                    <td>{{ $det->cantidad }}</td>
                    <td>S/ {{ number_format($det->precio_unitario, 2) }}</td>
                    <td>S/ {{ number_format($det->subtotal, 2) }}</td>
                </tr>
            @endforeach
        </tbody>
        <tfoot>
            <tr>
                <td colspan="3" style="text-align: right;">Descuento:</td>
                <td>- S/ {{ number_format($pedido->descuento, 2) }}</td>
            </tr>
            <tr>
                <td colspan="3" style="text-align: right;"><strong>Total a cobrar:</strong></td>
                <td><strong>S/ {{ number_format($pedido->total, 2) }}</strong></td>
            </tr>
        </tfoot>
    </table>

    <div class="acciones">
        @can('cambiarEstado', $pedido)
            @foreach ($pedido->transicionesPermitidas() as $nuevo)
                <form method="POST" action="{{ route('pedidos.estado', $pedido) }}"
                    @if ($nuevo === 'cancelado')
                        onsubmit="return confirm('¿Cancelar este pedido? El stock se devolverá al inventario.')"
                    @endif>
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="estado" value="{{ $nuevo }}">
                    <button type="submit"
                        class="{{ $nuevo === 'cancelado' ? 'secondary' : '' }}">
                        {{ \App\Models\Pedido::ACCIONES[$nuevo] ?? ucfirst($nuevo) }}
                    </button>
                </form>
            @endforeach
        @endcan

        @if ($pedido->esEditable() && auth()->user()->tieneRol('administrador', 'ventas'))
            <a href="{{ route('pedidos.edit', $pedido) }}" role="button">Editar</a>
        @endif
        <a href="{{ route('pedidos.index') }}">Volver al listado</a>
    </div>
@endsection