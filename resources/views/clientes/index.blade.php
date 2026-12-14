@extends('layouts.app')

@section('titulo', 'Clientes')

@section('contenido')
<hgroup>
    <h1>Clientes</h1>
    <p>{{ $clientes->total() }} clientes encontrados</p>
</hgroup>

<form method="GET" action="{{ route('clientes.index') }}" role="search">
    <input type="search" name="buscar" value="{{ $buscar }}"
           placeholder="Buscar por DNI o nombres">
    <button type="submit">Buscar</button>
</form>

@if (auth()->user()->tieneRol('administrador', 'ventas'))
    <p><a href="{{ route('clientes.create') }}" role="button">+ Registrar cliente</a></p>
@endif

<table>
    <thead>
        <tr>
            <th>DNI</th>
            <th>Nombres</th>
            <th>Celular</th>
            <th>Ciudad</th>
            <th></th>
        </tr>
    </thead>
    <tbody>
        @forelse ($clientes as $cliente)
            <tr>
                <td>{{ $cliente->dni }}</td>
                <td>{{ $cliente->nombres }}</td>
                <td>{{ $cliente->telefono }}</td>
                <td>{{ $cliente->ciudad }}</td>
                <td><a href="{{ route('clientes.show', $cliente) }}">Ver</a></td>
            </tr>
        @empty
            <tr><td colspan="5">No se encontraron clientes.</td></tr>
        @endforelse
    </tbody>
</table>

{{ $clientes->links('pagination::simple-tailwind') }}
@endsection