<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Productos</title>
</head>
<body>
    @extends('layouts.appProductos')
    
    @section('title', 'Listado de Productos')
    
    @section('content')
        <h2>Listado de Productos</h2>

        <p><a href="{{ route('products.create') }}">Crear producto</a></p>

        @if ($products->isEmpty())
            <p>No hay productos disponibles.</p>
        @else
            <table border="1" cellpadding="6">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Nombre</th>
                        <th>Descripción</th>
                        <th>Precio</th>
                        <th>Stock</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                        <tr>
                            <td>{{ $product->id }}</td>
                            <td><a href="{{ route('products.show', $product) }}">{{ $product->name }}</a></td>
                            <td>{{ $product->description }}</td>
                            <td>{{ number_format($product->price, 2, ',', '.') }} €</td>
                            <td>{{ $product->stock }}</td>
                            <td>
                                <a href="{{ route('products.edit', $product) }}">Editar</a>
                                <form action="{{ route('products.destroy', $product) }}" method="POST" style="display:inline"
                                    onsubmit="return confirm('¿Eliminar este producto?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        @endif
    @endsection
</body>
</html>