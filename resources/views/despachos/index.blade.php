@extends('layouts.app')

@section('titulo', 'Despachos del día')

@section('contenido')
    <h1>Despachos y entregas del día</h1>

    <form method="GET" action="{{ route('despachos.index') }}" class="grid">
        @unless ($esRepartidor)
            <label>Repartidor
                <select name="repartidor" onchange="this.form.submit()">
                    <option value="">Todos los repartidores</option>
                    @foreach ($repartidores as $rep)
                        <option value="{{ $rep->id }}" @selected($repartidorId == $rep->id)>
                            {{ $rep->name }}
                        </option>
                    @endforeach
                </select>
            </label>
        @endunless
        <label>Fecha de entrega
            <input type="date" name="fecha" value="{{ $dia->toDateString() }}" onchange="this.form.submit()">
        </label>
    </form>

    <div class="acciones" style="margin-bottom: 1rem;">
        <a href="{{ route('despachos.index', ['repartidor' => $repartidorId, 'fecha' => $anterior->toDateString()]) }}">← Día anterior</a>
        <strong>{{ $dia->copy()->locale('es')->translatedFormat('l d \d\e F \d\e Y') }}</strong>
        <a href="{{ route('despachos.index', ['repartidor' => $repartidorId, 'fecha' => $siguiente->toDateString()]) }}">Día siguiente →</a>
    </div>

    <p>{{ $despachos->count() }} entregas programadas para esta fecha.</p>

    <table>
        <thead>
            <tr>
                <th>Hora / Modalidad</th>
                <th>Pedido / Cliente</th>
                <th>Destino / Punto de encuentro</th>
                <th>Repartidor</th>
                <th>Estado</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse ($despachos as $despacho)
                <tr>
                    <td>
                        @if ($despacho->modalidad === 'cusco_local')
                            <strong>{{ $despacho->fecha_hora_entrega?->format('H:i') }}</strong> · Cusco Local
                        @else
                            <strong>Encomienda</strong> · {{ $despacho->agencia }}
                        @endif
                    </td>
                    <td>
                        #{{ $despacho->pedido->id }} — {{ $despacho->pedido->cliente->nombres }}<br>
                        <small>Tel: {{ $despacho->pedido->cliente->telefono }}</small>
                    </td>
                    <td>
                        {{ $despacho->modalidad === 'cusco_local' ? $despacho->punto_encuentro : $despacho->destino }}
                    </td>
                    <td>{{ $despacho->repartidor?->name ?? 'Sin asignar' }}</td>
                    <td><x-estado-pedido :estado="$despacho->pedido->estado" /></td>
                    <td><a href="{{ route('pedidos.show', $despacho->pedido) }}">Gestionar</a></td>
                </tr>
            @empty
                <tr><td colspan="6">No hay despachos programados para este día.</td></tr>
            @endforelse
        </tbody>
    </table>
@endsection