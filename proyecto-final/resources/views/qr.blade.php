<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Código QR</title>
    <link rel="stylesheet" href="{{ asset('css/qr.css') }}">
</head>
<body>
    <div class="container">
        <h1>Código QR del producto</h1>
        
        <div class="qr-container">
            {!! $qr !!}
        </div>
        
        <div class="buttons">
            <a href="{{ route('producto.lista') }}" class="btn btn-primary">Volver a la lista</a>
        </div>
    </div>
</body>
</html>
