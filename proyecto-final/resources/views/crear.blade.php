<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Crear Producto</title>
    <link rel="stylesheet" href="{{ asset('css/crear.css') }}">
</head>
<body>
    <div class="container">
        <h1>Crear nuevo producto</h1>

        @if ($errors->any())
            <div class="error-box">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('producto.guardar') }}" method="POST" class="form-box">
            @csrf
            <label>Nombre:</label>
            <input type="text" name="nombre" value="{{ old('nombre') }}" required>

            <label>Precio:</label>
            <input type="number" step="0.01" name="precio" value="{{ old('precio') }}" required>

            <label>Stock:</label>
            <input type="number" name="stock" value="{{ old('stock') }}" required>

            <button type="submit" class="btn btn-primary">Guardar</button>
        </form>

        <div class="buttons">
            <a href="{{ route('producto.lista') }}" class="btn btn-secondary">Volver a la lista</a>
        </div>
    </div>
</body>
</html>
