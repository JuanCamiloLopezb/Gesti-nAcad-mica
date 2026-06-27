<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Estudiante</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<body>

<div class="container mt-5">
    <h1>Registrar Nuevo Estudiante</h1>
    
    <form action="/estudiantes/guardar" method="POST">
        
        <input type="hidden" name="_token" value="<?php echo csrf_token(); ?>">

        <div class="mb-3">
            <label for="nombre">Nombre: </label>
            <input type="text" class="form-control" name="nombre" id="nombre" required>
        </div>

        <div class="mb-3">
            <label for="apellido">Apellido: </label>
            <input type="text" class="form-control" name="apellido" id="apellido" required>
        </div>

        <div class="mb-3">
            <label for="correo">Correo: </label>
            <input type="email" class="form-control" name="correo" id="correo" required>
        </div>

        <div class="mb-3">
            <label for="programa">Programa: </label>
            <input type="text" class="form-control" name="programa" id="programa" required>
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>

</body>
</html>