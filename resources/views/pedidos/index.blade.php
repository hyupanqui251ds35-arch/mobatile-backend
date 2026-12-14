@extends('layouts.app')

@section('titulo', 'Pedidos')

@section('contenido')
    <h1>Pedidos</h1>

    <form method="GET" action="{{ route('pedidos.index') }}" class="grid">
        <label>Fecha
            <input type="date" name="fecha" value="{{ request('fecha') }}">
        </label>
        <label>Canal de venta
            <select name="canal">
                <option value="">Todos</option>
                @foreach (\App\Models\Pedido::CANALES as $c)
                    <option value="{{ $c }}" @selected(request('canal') === $c)>
                        {{ ucfirst($c) }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>Estado
            <select name="estado">
                <option value="">Todos</option>
                @foreach (\App\Models\Pedido::ESTADOS as $e)
                    <option value="{{ $e }}" @selected(request('estado') === $e)>
                        {{ ucfirst(str_replace('_', ' ', $e)) }}
                    </option>
                @endforeach
            </select>
        </label>
        <label>Cliente
            <input type="search" name="buscar" placeholder="Nombre o DNI"
                   value="{{ request('buscar') }}">
        </label>
        <button type="submit">Filtrar</button>
    </form>

    <div class="acciones" style="margin-bottom: 1rem;">
        <a href="{{ route('pedidos.index', ['fecha' => today()->toDateString()]) }}">Pedidos de hoy</a>
        <a href="{{ route('pedidos.index') }}">Quitar filtros</a>
        @if (auth()->user()->tieneRol('administrador', 'ventas'))
            <a href="{{ route('pedidos.create') }}" role="button">+ Nuevo pedido</a>
        @endif
    </div>

    <table>
        <thead>
            <tr>
                <th>#</th>
                <th>Fecha</th>
                <th>Cliente</th>
                <th>Canal / Entrega</th>
                <th>Total</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
        @forelse ($pedidos as $pedido)
            <tr>
                <td><strong>#{{ $pedido->id }}</strong></td>
                <td>{{ $pedido->created_at->format('d/m/Y H:i') }}</td>
                <td>{{ $pedido->cliente->nombres }} <small>({{ $pedido->cliente->dni }})</small></td>
                <td>
                    {{ ucfirst($pedido->canal_venta) }} ·
                    <small>{{ $pedido->despacho?->modalidad === 'cusco_local' ? 'Cusco Local' : 'Encomienda Nacional' }}</small>
                </td>
                <td>S/ {{ number_format($pedido->total, 2) }}</td>
                <td><x-estado-pedido :estado="$pedido->estado" /></td>
                <td><a href="{{ route('pedidos.show', $pedido) }}">Ver</a></td>
            </tr>
        @empty
            <tr><td colspan="7">No hay pedidos con esos filtros.</td></tr>
        @endforelse
        </tbody>
    </table>

    {{ $pedidos->links('pagination::simple-tailwind') }}
@endsection