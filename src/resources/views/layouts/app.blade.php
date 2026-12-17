<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title')</title>
</head>
<body>
    <header>
        <h1>Mi Aplicación de Notas</h1>
        <nav>
            <a href="{{ route('note.index') }}">Inicio</a>
            <a href="{{ route('note.create') }}">Crear Nota</a>
        </nav>
    </header>

    <main>
        @yield('content')
    </main>
</body>
</html>