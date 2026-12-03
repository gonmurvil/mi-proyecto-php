<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Usuarios</title>
</head>
<body>
    <h1>Listado de Usuarios</h1>
    @if ($usuarios->isEmpty())
        <p>No hay usuarios disponibles.</p>
    @else
        <ul>
            @foreach ($usuarios as $usuario)
                @switch(true)
                    @case($usuario->age < 18)
                        <li>{{ $usuario->name }} es menor de edad. {{ $usuario->age}}</li>
                        @break

                    @case($usuario->age >= 18 && $usuario->age <= 65)
                        <li>{{ $usuario->name }} es adulto. {{ $usuario->age}}</li>
                        @break

                    @default
                        <li>{{ $usuario->name }} es jubilado.{{ $usuario->age}}</li>
                @endswitch
            @endforeach
        </ul>
    @endif
</body>
</html>