<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Generar Productos</title>
    <link rel="stylesheet" href="{{ asset('css/styles.css') }}">
</head>
<body>
    <a href="{{ route('producto.lista') }}">
        <button type="button" class="btn-secondary">Volver a la lista antigua</button>
    </a>

    <div class="container-center">
        <form action="{{ route('producto.generar') }}" method="POST" style="margin: 0;">
            @csrf
            <button type="submit" class="btn-primary">Generar Productos</button>
        </form>

        <h1>Generar 50 productos aleatorios</h1>
    </div>
</body>


</html>
