<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>create product</title>
</head>

<body>
    @extends('layouts.appProductos')

    @section('title', 'Crear Nuevo Producto')

    @section('content')
        <h2>Crear Producto</h2>
        <form action="{{ route('products.store') }}" method="POST">
            @csrf
            <label>Nombre:</label>
            <input type="text" name="name" required>

            <label>Descripción:</label>
            <textarea name="description" required></textarea>

            <label>Precio:</label>
            <input type="number" name="price" step="0.01" min="0" required>

            <label>Stock:</label>
            <input type="number" name="stock" min="0" required>

            <button type="submit">Guardar</button>
            <a href="{{ route('products.index') }}">Cancelar</a>
        </form>
    @endsection
</body>

</html>