<!DOCTYPE html>
<html lang="es" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('titulo', 'MoBatile') — MoBatile</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/@picocss/pico@2/css/pico.min.css">
    <style>
        /* Identidad visual MoBatile: Café de especialidad y Cacao (Yanatile - Cusco) */
        :root, [data-theme="light"] {
            --pico-font-size: 93.75%; /* Compacta la tipografía de Pico CSS (~15px estándar) */
            --pico-spacing: 0.85rem;
            --pico-form-element-spacing-vertical: 0.55rem;
            --pico-form-element-spacing-horizontal: 0.85rem;
            --pico-background-color: #f7f3ee;
            --pico-card-background-color: #ffffff;
            --pico-color: #2b211a;
            --pico-muted-color: #6e5d52;
            --pico-muted-border-color: #e4d9cd;
            --pico-primary: #5c3a21;
            --pico-primary-background: #5c3a21;
            --pico-primary-border: #5c3a21;
            --pico-primary-hover: #3e2514;
            --pico-primary-hover-background: #3e2514;
            --pico-primary-hover-border: #3e2514;
            --pico-primary-focus: rgba(200, 138, 54, 0.25);
            --pico-secondary: #8c5a2b;
            --pico-secondary-background: #8c5a2b;
            --pico-secondary-hover: #6e441e;
            --pico-form-element-background-color: #fffdfa;
            --pico-form-element-border-color: #d6c7b8;
            --pico-form-element-focus-color: #c88a36;
        }

        body {
            min-height: 100vh;
        }

        /* Evita flechas SVG gigantes en la paginación de Laravel */
        nav svg {
            width: 1.1rem;
            height: 1.1rem;
            vertical-align: middle;
        }

        /* Fuerza paleta MoBatile en botones y enlaces role="button" */
        [role="button"], button[type="submit"] {
            background-color: #5c3a21;
            border-color: #5c3a21;
            color: #ffffff;
        }

        [role="button"]:hover, button[type="submit"]:hover {
            background-color: #3e2514;
            border-color: #3e2514;
        }

        [role="button"].secondary, button.secondary {
            background-color: #8c5a2b;
            border-color: #8c5a2b;
        }

        header.container {
            background: linear-gradient(135deg, #2c1a12, #5c3a21);
            color: #ffffff;
            border-radius: 0 0 12px 12px;
            padding: 0.5rem 1.25rem;
            margin-bottom: 1.5rem;
            border-bottom: 3px solid #c88a36;
            box-shadow: 0 4px 12px rgba(44, 26, 18, 0.12);
        }

        header.container nav strong {
            color: #f5d096;
            font-size: 1.05rem;
            letter-spacing: 0.4px;
        }

        header.container nav a {
            color: #f7f3ee;
            font-size: 0.95rem;
        }

        header.container nav a:hover {
            color: #f5d096;
        }

        header.container nav small {
            color: #e6dcd2;
        }

        article {
            border: 1px solid #e4d9cd;
            box-shadow: 0 4px 14px rgba(44, 26, 18, 0.06);
        }

        h1 { font-size: 1.65rem; color: #2c1a12; }
        h2 { font-size: 1.3rem; color: #2c1a12; }

        table thead {
            background-color: #efe7dd;
        }

        .aviso-ok    { border-left: 6px solid #2f7d52; background: #f2faf5; }
        .aviso-error { border-left: 6px solid #b3261e; background: #fdf3f3; }
        .acciones {
                        display: flex;
                        gap: 0.75rem;
                        align-items: center;
                        margin-top: 1rem;
                    }

                    .acciones button,
                    .acciones [role="button"] {
                        width: auto;
                        margin-bottom: 0;
                    }
        .estado-activo   { background: #e6f2ea; color: #2f7d52; padding: 0.15rem 0.5rem; border-radius: 6px; }
        .estado-inactivo { background: #f6e3e3; color: #b3261e; padding: 0.15rem 0.5rem; border-radius: 6px; }

        .est-pendiente      { background: #fbf4e6; color: #8a5a00; padding: 0.15rem 0.5rem; border-radius: 6px; }
        .est-confirmado     { background: #e8f0f8; color: #2d5b8a; padding: 0.15rem 0.5rem; border-radius: 6px; }
        .est-en_preparacion { background: #f3e8ff; color: #6b21a8; padding: 0.15rem 0.5rem; border-radius: 6px; }
        .est-enviado        { background: #e0f2fe; color: #0369a1; padding: 0.15rem 0.5rem; border-radius: 6px; }
        .est-entregado      { background: #e6f2ea; color: #1f6b45; padding: 0.15rem 0.5rem; border-radius: 6px; }
        .est-cancelado      { background: #f6e3e3; color: #b3261e; padding: 0.15rem 0.5rem; border-radius: 6px; }

        nav form { margin: 0; }
        nav form button[type="submit"] {
            margin: 0;
            padding: .3rem .85rem;
            background-color: transparent;
            color: #f5d096;
            border-color: #c88a36;
            font-size: 0.85rem;
        }
        nav form button[type="submit"]:hover {
            background-color: #c88a36;
            color: #2c1a12;
        }
    </style>
</head>
<body>
    <header class="container">
        <nav>
            <ul><li><strong>MoBatile • Café & Cacao</strong></li></ul>
            @auth
                <ul>
                    <li><a href="{{ route('inicio') }}">Inicio</a></li>
                    <li><a href="{{ route('clientes.index') }}">Clientes</a></li>
                    <li><a href="{{ route('productos.index') }}">Productos</a></li>
                    <li><a href="{{ route('pedidos.index') }}">Pedidos</a></li>
                    @if (auth()->user()->tieneRol('administrador'))
                        <li><a href="{{ route('usuarios.index') }}">Usuarios</a></li>
                    @endif
                    <li><a href="{{ route('despachos.index') }}">Despachos</a></li>
                </ul>
                <ul>
                    <li><small>{{ auth()->user()->name }} • {{ auth()->user()->nombreRol() }}</small></li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="secondary outline">Salir</button>
                        </form>
                    </li>
                </ul>
            @endauth
        </nav>
    </header>

    <main class="container">
        @if (session('ok'))
            <article class="aviso-ok">{{ session('ok') }}</article>
        @endif
        @if (session('error'))
            <article class="aviso-error">{{ session('error') }}</article>
        @endif

        @yield('contenido')
    </main>
</body>
</html>