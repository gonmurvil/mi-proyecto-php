<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resources</title>
</head>
<body>
    <h1>Listado de Recursos</h1>
    
    <ul>
        @foreach ($recursos as $recurso)
            <li>
                <strong>{{ $recurso->titulo }}</strong><br>
                Usuario: {{ $recurso->user->name }}<br>
                Descripción: {{ $recurso->descripcion }}
            </li>
        @endforeach
    </ul>
</body>
</html>