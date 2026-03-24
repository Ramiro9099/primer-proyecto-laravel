<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Resultado</title>
    <link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <div class="form-container" style="text-align: center;">
        
        <div class="icon-check">✓</div>
        
        <h1 class="mensaje-exito">{{ $mensaje }}</h1>
        
        <p class="subtexto">La operación se completó con éxito.</p>
        
        <a href="/" class="btn-regresar">
            ← Volver al inicio
        </a>
        
    </div>

</body>
</html>