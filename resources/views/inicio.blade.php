@extends('layouts.app')

@section('titulo', 'Inicio')

@section('contenido')
<article>
    <h1>Sistema de Gestión — MoBatile</h1>
    <p>Control centralizado de clientes, catálogo artesanal de café y cacao de Yanatile (Cusco), pedidos multicanal y despachos.</p>
    <a href="{{ route('clientes.index') }}" role="button">Ir a Clientes</a>
</article>
@endsection