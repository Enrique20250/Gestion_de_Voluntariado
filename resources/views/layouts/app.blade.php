<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Gestión de Voluntariado</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <nav class="portal-menu">
        <a href="{{ route('home') }}">Inicio</a>
        @guest
            <a href="{{ route('login') }}">Iniciar sesión</a>
            <a href="{{ route('register') }}">Registrarse</a>
        @endguest
        @auth
            @if (auth()->user()->tipo_usuario == 'voluntario')
                <a href="{{ route('voluntario.inicio') }}">Panel del Voluntario</a>
            @endif

            @if (auth()->user()->tipo_usuario == 'coordinador')
                <a href="{{ route('coordinador.inicio') }}">Panel del Coordinador</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        @endauth
    </nav>
    <main>
        @yield('content')
    </main>

    <footer>
        <p>Portal de Gestión de Voluntariado</p>
    </footer>
</body>
</html>