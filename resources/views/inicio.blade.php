@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
    @php
        $totalClientes    = \App\Models\Cliente::count();
        $productosActivos = \App\Models\Producto::activos()->count();
        $pedidosHoy       = \App\Models\Pedido::delDia(today())->count();
        $pedidosActivos   = \App\Models\Pedido::activos()->count();
        $ultimosPedidos   = \App\Models\Pedido::visiblesPara(auth()->user())
                                ->with(['cliente', 'despacho'])
                                ->latest()
                                ->take(5)
                                ->get();
    @endphp

    {{-- Hero Banner estilo MoBatile --}}
    <article style="background: linear-gradient(135deg, #4a2c11 0%, #6b3f19 65%, #8c5828 100%); color: #fffaf3; border: none; border-bottom: 4px solid #d49a2a; border-radius: 12px; padding: 2rem; margin-bottom: 1.5rem;">
        <small style="text-transform: uppercase; letter-spacing: 0.1em; color: #f5c869; font-weight: 700;">
            Yanatile · Valle de La Convención, Cusco
        </small>
        <h1 style="color: #ffffff; margin: 0.35rem 0 0.6rem 0; font-size: 1.9rem;">
            MoBatile · Café de Especialidad &amp; Cacao
        </h1>
        <p style="color: #f3e6d3; max-width: 68ch; margin-bottom: 1.25rem;">
            Panel central de comercialización multicanal, control atómico de inventario y logística dual (entregas locales en Cusco y encomiendas nacionales).
        </p>

        <div class="acciones" style="margin-top: 0;">
            @if (auth()->user()->tieneRol('administrador', 'ventas'))
                <a href="{{ route('pedidos.create') }}" role="button"
                   style="background: #d49a2a; border-color: #d49a2a; color: #2b1807; font-weight: 700;">
                    + Registrar Pedido
                </a>
            @endif
            <a href="{{ route('despachos.index') }}" role="button"
               style="background: rgba(255,255,255,0.14); border-color: rgba(255,255,255,0.35); color: #ffffff;">
                Ver Despachos del Día
            </a>
            <a href="{{ route('productos.index') }}" role="button"
               style="background: transparent; border-color: rgba(255,255,255,0.35); color: #f5c869;">
                Catálogo y Stock
            </a>
        </div>
    </article>

    {{-- Tarjetas de métricas en tiempo real --}}
    <div class="grid" style="margin-bottom: 1.5rem;">
        <article style="border-left: 4px solid #593618; margin-bottom: 0;">
            <small style="color: #6b5847; font-weight: 600;">CLIENTES REGISTRADOS</small>
            <h2 style="margin: 0.25rem 0; color: #3d230d;">{{ $totalClientes }}</h2>
            <a href="{{ route('clientes.index') }}" style="font-size: 0.85rem;">Gestionar directorio →</a>
        </article>

        <article style="border-left: 4px solid #1f6b45; margin-bottom: 0;">
            <small style="color: #6b5847; font-weight: 600;">CATÁLOGO ACTIVO</small>
            <h2 style="margin: 0.25rem 0; color: #1f6b45;">{{ $productosActivos }} <small style="font-size: 0.9rem; font-weight: 400;">productos</small></h2>
            <a href="{{ route('productos.index') }}" style="font-size: 0.85rem;">Revisar inventario →</a>
        </article>

        <article style="border-left: 4px solid #d49a2a; margin-bottom: 0;">
            <small style="color: #6b5847; font-weight: 600;">PEDIDOS DE HOY</small>
            <h2 style="margin: 0.25rem 0; color: #8a5a00;">{{ $pedidosHoy }}</h2>
            <a href="{{ route('pedidos.index', ['fecha' => today()->toDateString()]) }}" style="font-size: 0.85rem;">Ver ventas de hoy →</a>
        </article>

        <article style="border-left: 4px solid #2d5b8a; margin-bottom: 0;">
            <small style="color: #6b5847; font-weight: 600;">EN CURSO / POR ENTREGAR</small>
            <h2 style="margin: 0.25rem 0; color: #2d5b8a;">{{ $pedidosActivos }}</h2>
            <a href="{{ route('despachos.index') }}" style="font-size: 0.85rem;">Ir a ruta de entrega →</a>
        </article>
    </div>

    {{-- Últimos pedidos recientes --}}
    <article>
        <header style="display: flex; justify-content: space-between; align-items: center;">
            <strong>Actividad reciente de pedidos</strong>
            <a href="{{ route('pedidos.index') }}" style="font-size: 0.9rem;">Ver todos los pedidos →</a>
        </header>

        <table style="margin-bottom: 0;">
            <thead>
                <tr>
                    <th>#</th>
                    <th>Cliente</th>
                    <th>Canal / Modalidad</th>
                    <th>Total</th>
                    <th>Estado</th>
                    <th></th>
                </tr>
            </thead>
            <tbody>
                @forelse ($ultimosPedidos as $ped)
                    <tr>
                        <td><strong>#{{ $ped->id }}</strong></td>
                        <td>{{ $ped->cliente->nombres }}</td>
                        <td>
                            {{ ucfirst($ped->canal_venta) }} ·
                            <small>{{ $ped->despacho?->modalidad === 'cusco_local' ? 'Cusco Local' : 'Encomienda Nacional' }}</small>
                        </td>
                        <td>S/ {{ number_format($ped->total, 2) }}</td>
                        <td><x-estado-pedido :estado="$ped->estado" /></td>
                        <td><a href="{{ route('pedidos.show', $ped) }}">Ver</a></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6">Aún no hay pedidos registrados.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </article>
@endsection