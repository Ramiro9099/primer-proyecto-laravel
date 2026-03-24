<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Formulario de Usuario</title>
    <<link rel="stylesheet" href="{{ asset('css/estilos.css') }}">
</head>
<body>

    <div class="form-container">
        <h1>Formulario</h1>
        
        <form method="POST" action="/procesar">
            @csrf
            
            <div class="form-group">
                <label for="nombre">Nombre:</label>
                <input type="text" id="nombre" name="nombre" placeholder="Escribe tu nombre">
            </div>

            <div class="form-group">
                <label for="edad">Edad:</label>
                <input type="number" id="edad" name="edad" placeholder="0">
            </div>

            <button type="submit">Enviar Registro</button>
        </form>
    </div>

</body>
</html>