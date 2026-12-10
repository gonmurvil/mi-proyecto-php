<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Usuarios con recursos</h1>

<ul>
@foreach ($usuarios as $usuario)
    <li>
        <strong>{{ $usuario->name }}</strong> ({{ $usuario->email }})

        <ul>
            @foreach ($usuario->recursos as $recurso)
                <li>
                    {{ $recurso->titulo }}
                    @if($recurso->descripcion)
                        – {{ $recurso->descripcion }}
                    @endif
                </li>
            @endforeach
        </ul>
    </li>
@endforeach
</ul>
</body>
</html>