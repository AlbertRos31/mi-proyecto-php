<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Usuarios</title>
</head>
<body>
    <h1>Listado de usuarios</h1>

    @if (/*$usuarios->isEmpty()*/$usuarios===0) //1. obtener info con USER 2. obtenerinfo con DB(TODAS)
        <p>No hay usuarios disponibles.</p>
    @else
        <ul>
            @foreach ($usuarios as $usuario)
                <li>
                    {{ $loop->iteration }}. {{ $usuario->name }}
                    ({{ $usuario->age }} años)

                    @switch(true)
                        @case($usuario->age < 18)
                            — Es menor de edad.
                            @break

                        @case($usuario->age <= 65)
                            — Es adulto.
                            @break

                        @default
                            — Es jubilado.
                    @endswitch
                </li>
            @endforeach
        </ul>
    @endif
</body>
</html>