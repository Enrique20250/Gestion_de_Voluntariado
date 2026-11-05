<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal de Gestión de Voluntariado</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <header>
        <h1>Portal de Gestión de Voluntariado</h1>
    </header>
    <nav>
        <a href="/">Inicio</a>
        @auth
            <a href="/dashboard">Dashboard</a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit">Cerrar sesión</button>
            </form>
        @else
            <a href="/login">Iniciar sesión</a>
            <a href="/register">Registrarse</a>
        @endauth
    </nav>
    <main>
        @yield('content')
    </main>
    <footer>
        <p>Portal de Gestión de Voluntariado - 2026</p>
    </footer>
</body>
</html>

