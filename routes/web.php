<?php

use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\SesionController;
use App\Http\Controllers\UsuarioController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PedidoController;
use App\Http\Controllers\DespachoController;

// Solo invitados (sin sesión)
Route::middleware('guest')->group(function () {
    Route::get('/login', [SesionController::class, 'create'])->name('login');
    Route::post('/login', [SesionController::class, 'store'])
        ->middleware('throttle:5,1')
        ->name('login.store');
});

// Solo usuarios autenticados
Route::middleware('auth')->group(function () {
    Route::get('/', fn () => view('inicio'))->name('inicio');
    Route::post('/logout', [SesionController::class, 'destroy'])->name('logout');
    
    Route::middleware('rol:administrador,ventas')->group(function () {
        Route::resource('pedidos', PedidoController::class)
            ->only(['create', 'store', 'edit', 'update']);
    });

// 2. DESPUÉS: Listado, ficha individual (show) y cambio de estado
    Route::patch('pedidos/{pedido}/estado', [PedidoController::class, 'cambiarEstado'])
        ->name('pedidos.estado');

    Route::resource('pedidos', PedidoController::class)
        ->only(['index', 'show']);
    Route::get('despachos', [DespachoController::class, 'index'])->name('despachos.index');


    // Solo Administrador
    Route::middleware('rol:administrador')->group(function () {
        Route::resource('clientes', ClienteController::class)->only(['destroy']);

        Route::resource('productos', ProductoController::class)
            ->only(['create', 'store', 'edit', 'update']);
        Route::patch('productos/{producto}/estado', [ProductoController::class, 'cambiarEstado'])
            ->name('productos.estado');

        Route::resource('usuarios', UsuarioController::class)
            ->parameters(['usuarios' => 'usuario'])
            ->except(['show']);
    });

    // Administrador y Ventas
    Route::middleware('rol:administrador,ventas')->group(function () {
        Route::resource('clientes', ClienteController::class)
            ->only(['create', 'store', 'edit', 'update']);
        Route::resource('pedidos', PedidoController::class)
        ->only(['create', 'store', 'edit', 'update']);
    });

    // Cualquier usuario autenticado (lectura al final)
    Route::resource('clientes', ClienteController::class)->only(['index', 'show']);
    Route::resource('productos', ProductoController::class)->only(['index', 'show']);
});