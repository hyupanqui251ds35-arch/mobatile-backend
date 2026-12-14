@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
<div style="display: flex; justify-content: center; align-items: center; min-height: 75vh;">
    <article style="width: 100%; max-width: 420px; padding: 2rem; border-radius: 16px; border-top: 4px solid #c88a36;">
        <header style="text-align: center; margin-bottom: 1.5rem; background: none; border: none; padding: 0;">
            <small style="color: #8c5a2b; font-weight: 700; letter-spacing: 1px;">YANATILE • CUSCO</small>
            <h2 style="margin: 0.25rem 0; color: #2c1a12;">Bienvenido a MoBatile</h2>
            <p style="margin: 0; font-size: 0.9rem; color: #6e5d52;">Ingresa tus credenciales para continuar</p>
        </header>

        <form method="POST" action="{{ route('login.store') }}" novalidate>
            @csrf

            <label>Correo electrónico
                <input type="email" name="email" value="{{ old('email') }}"
                       placeholder="usuario@mobatile.com"
                       autocomplete="username" autofocus
                       @error('email') aria-invalid="true" @enderror>
                @error('email') <small>{{ $message }}</small> @enderror
            </label>

            <label>Contraseña
                <input type="password" name="password"
                       placeholder="••••••••"
                       autocomplete="current-password"
                       @error('password') aria-invalid="true" @enderror>
                @error('password') <small>{{ $message }}</small> @enderror
            </label>

            <label style="font-size: 0.9rem; margin-bottom: 1.25rem;">
                <input type="checkbox" name="recordar" value="1">
                Mantener la sesión iniciada
            </label>

            <button type="submit" style="width: 100%; background-color: #5c3a21; border-color: #5c3a21;">
                Ingresar al sistema
            </button>
        </form>
    </article>
</div>
@endsection