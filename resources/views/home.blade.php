<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>TECHNOVA - Home</title>
</head>
<body>
    <h1>Bienvenido a TECHNOVA</h1>

    @if (session('success'))
        <p style="color: green;">{{ session('success') }}</p>
    @endif

    @auth
        <p>Hola, {{ auth()->user()->name }} 👋</p>
        <form method="POST" action="{{ route('logout') }}">
            @csrf
            <button type="submit">Cerrar sesión</button>
        </form>
    @else
        <a href="{{ route('login') }}">Iniciar sesión</a> |
        <a href="{{ route('register') }}">Registrarse</a>
    @endauth
</body>
</html>
