@extends('layouts.app')

@section('titulo', 'Catálogo de Productos')

@section('contenido')
<hgroup>
    <h1>Catálogo de Productos</h1>
    <p>{{ $productos->total() }} presentaciones encontradas</p>
</hgroup>

<form method="GET" action="{{ route('productos.index') }}">
    <div class="grid">
        <input type="search" name="buscar" value="{{ $buscar }}"
               placeholder="SKU, nombre o presentación">

        <select name="categoria">
            <option value="">Todas las categorías</option>
            @foreach (\App\Models\Producto::CATEGORIAS as $clave => $etiqueta)
                <option value="{{ $clave }}" @selected($categoria === $clave)>
                    {{ $etiqueta }}
                </option>
            @endforeach
        </select>

        <select name="estado">
            <option value="activos" @selected($estado === 'activos')>Activos</option>
            <option value="inactivos" @selected($estado === 'inactivos')>Inactivos</option>
            <option value="todos" @selected($estado === 'todos')>Todos</option>
        </select>

        <button type="submit">Filtrar</button>
    </div>
</form>

@if (auth()->user()->tieneRol('administrador'))
    <p><a href="{{ route('productos.create') }}" role="button">+ Registrar producto</a></p>
@endif

<table>
    <thead>
        <tr>
            <th>SKU</th>
            <th>Producto</th>
            <th>Categoría</th>
            <th>Precio</th>
            <th>Stock</th>
            <th>Ventas</th>
            <th>Estado</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($productos as $prod)
            <tr>
                <td><code>{{ $prod->codigo }}</code></td>
                <td>{{ $prod->nombre }} ({{ $prod->presentacion }})</td>
                <td>{{ \App\Models\Producto::CATEGORIAS[$prod->categoria] ?? $prod->categoria }}</td>
                <td>S/ {{ number_format($prod->precio, 2) }}</td>
                <td>{{ $prod->stock }} unid.</td>
                <td>{{ $prod->detalle_pedidos_count }}</td>
                <td><x-estado :activo="$prod->activo" /></td>
                <td><a href="{{ route('productos.show', $prod) }}">Ver</a></td>
            </tr>
        @empty
            <tr><td colspan="8">No se encontraron productos.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $productos->links('pagination::simple-tailwind') }}
@endsection