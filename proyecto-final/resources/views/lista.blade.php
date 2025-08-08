<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Productos</title>
    <link rel="stylesheet" href="{{ asset('css/lista.css') }}">
</head>
<body>
    <div class="container">
        <h1>Productos Generados</h1>

        <div class="buttons">
            <a href="{{ route('producto.index') }}" class="btn btn-primary">Volver a generar productos</a>
            <a href="{{ route('producto.crear') }}" class="btn btn-secondary">Crear nuevo producto</a>
        </div>

        @if(session('success'))
            <p class="success-message">{{ session('success') }}</p>
        @endif

        <ul class="product-list">
            @foreach ($productos as $producto)
                <li class="product-item">
                    <div class="product-info">
                        <strong>{{ $producto->nombre }}</strong> - 
                        Precio: ${{ $producto->precio }} - 
                        Stock: {{ $producto->stock }}
                    </div>

                    <div class="product-actions">
                        <a href="{{ route('producto.mostrar', $producto->id) }}" class="btn btn-view">Ver</a>
                        <a href="{{ route('producto.qr', $producto->id) }}" class="btn btn-qr">QR</a>
                        <a href="{{ route('producto.editar', $producto->id) }}" class="btn btn-edit">Editar</a>

                        <form action="{{ route('producto.eliminar', $producto->id) }}" method="POST" class="form-delete" onsubmit="return confirm('¿Seguro que quieres eliminar este producto?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-delete">Eliminar</button>
                        </form>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</body>
</html>
