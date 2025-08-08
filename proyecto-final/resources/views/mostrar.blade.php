<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Detalle del Producto</title>
    <link rel="stylesheet" href="{{ asset('css/mostrar.css') }}">
</head>
<body>
    <div class="container">
        <h1>Producto: {{ $producto->nombre }}</h1>

        <div class="details">
            <p><strong>Precio:</strong> ${{ $producto->precio }}</p>
            <p><strong>Stock disponible:</strong> {{ $producto->stock }}</p>
        </div>

        <div class="buttons">
            <a href="{{ route('producto.lista') }}" class="btn btn-primary">Volver a la lista</a>
        </div>
    </div>
</body>
</html>
