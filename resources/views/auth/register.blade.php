<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro - TECHNOVA</title>
</head>
<body>
    <h1>Registro</h1>

    @if ($errors->any())
        <ul style="color: red;">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('register.post') }}">
        @csrf
        <div>
            <label>Nombre</label>
            <input type="text" name="name" value="{{ old('name') }}">
        </div>

        <div>
            <label>Correo</label>
            <input type="email" name="email" value="{{ old('email') }}">
        </div>

        <div>
            <label>Contraseña</label>
            <input type="password" name="password">
        </div>

        <div>
            <label>Confirmar contraseña</label>
            <input type="password" name="password_confirmation">
        </div>

        <button type="submit">Registrarse</button>
    </form>

    <p>¿Ya tienes cuenta? <a href="{{ route('login') }}">Inicia sesión</a></p>
</body>
</html>
