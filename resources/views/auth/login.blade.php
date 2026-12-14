@extends('layouts.app')

@section('titulo', 'Iniciar sesión')

@section('contenido')
    <div style="max-width: 880px; margin: 2.5rem auto; border-radius: 16px; overflow: hidden; box-shadow: 0 18px 40px rgba(61, 35, 13, 0.14); border: 1px solid #eadcc9; background: #ffffff; display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr));">

        {{-- Panel izquierdo: Identidad de marca MoBatile --}}
        <div style="background: linear-gradient(155deg, #3d230d 0%, #5e3614 55%, #854f21 100%); color: #fffaf3; padding: 2.75rem 2.25rem; display: flex; flex-direction: column; justify-content: space-between; border-right: 3px solid #d49a2a;">
            <div>
                <span style="display: inline-block; background: rgba(212, 154, 42, 0.18); border: 1px solid #d49a2a; color: #f5c869; padding: 0.25rem 0.75rem; border-radius: 999px; font-size: 0.75rem; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase;">
                    Yanatile · Cusco · Perú
                </span>

                <h1 style="color: #ffffff; font-size: 1.95rem; margin: 1.1rem 0 0.75rem 0; line-height: 1.2;">
                    MoBatile<br>
                    <span style="color: #f5c869; font-size: 1.35rem; font-weight: 500;">Café de Especialidad &amp; Cacao</span>
                </h1>

                <p style="color: #f0e2cf; font-size: 0.95rem; line-height: 1.55; margin-bottom: 1.5rem;">
                    Plataforma centralizada de gestión comercial, control atómico de inventario y trazabilidad logística desde el valle de Yanatile hasta Cusco y todo el Perú.
                </p>
            </div>

            <div style="border-top: 1px solid rgba(255, 255, 255, 0.16); padding-top: 1.1rem; font-size: 0.82rem; color: #e5d2b8;">
                <div style="margin-bottom: 0.35rem;">✓ Control transaccional en tiempo real</div>
                <div style="margin-bottom: 0.35rem;">✓ Logística dual: Cusco Local &amp; Encomiendas</div>
                <div>✓ Acceso seguro por roles operativos</div>
            </div>
        </div>

        {{-- Panel derecho: Formulario de acceso --}}
        <div style="padding: 2.75rem 2.25rem; background: #fffdf9;">
            <div style="margin-bottom: 1.5rem;">
                <small style="color: #8a5a00; font-weight: 700; letter-spacing: 0.08em; text-transform: uppercase;">
                    Acceso al Sistema
                </small>
                <h2 style="color: #3d230d; margin: 0.25rem 0 0.35rem 0; font-size: 1.55rem;">
                    Bienvenido de nuevo
                </h2>
                <p style="color: #6b5847; font-size: 0.9rem; margin: 0;">
                    Ingresa tus credenciales autorizadas para continuar.
                </p>
            </div>

            <form method="POST" action="{{ route('login.store') }}" novalidate>
                @csrf

                <label style="color: #3d230d; font-weight: 600;">
                    Correo electrónico
                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           placeholder="usuario@mobatile.com"
                           required
                           autofocus
                           @error('email') aria-invalid="true" @enderror
                           style="margin-top: 0.35rem; border-radius: 8px;">
                    @error('email')
                        <small style="color: #b42318;">{{ $message }}</small>
                    @enderror
                </label>

                <label style="color: #3d230d; font-weight: 600;">
                    Contraseña
                    <input type="password"
                           name="password"
                           placeholder="••••••••"
                           required
                           @error('password') aria-invalid="true" @enderror
                           style="margin-top: 0.35rem; border-radius: 8px;">
                    @error('password')
                        <small style="color: #b42318;">{{ $message }}</small>
                    @enderror
                </label>

                <label style="display: flex; align-items: center; gap: 0.5rem; margin: 0.5rem 0 1.25rem 0; font-size: 0.9rem; color: #5c4938; cursor: pointer;">
                    <input type="checkbox" name="remember" {{ old('remember') ? 'checked' : '' }} style="margin: 0;">
                    Mantener la sesión iniciada
                </label>

                <button type="submit"
                        style="width: 100%; background: linear-gradient(135deg, #4a2c11 0%, #6b3f19 100%); border: 1px solid #d49a2a; color: #fffaf3; font-weight: 700; padding: 0.8rem; border-radius: 8px; letter-spacing: 0.02em;">
                    Ingresar al sistema →
                </button>
            </form>
        </div>

    </div>
@endsection