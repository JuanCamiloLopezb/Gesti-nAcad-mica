<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Sistema Académico</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

    <div class="container mt-3">
        <h1>SISTEMA DE GESTIÓN ACADÉMICA</h1>
        <nav>
            <a href="/">Inicio</a> | 
            <a href="/estudiantes">Estudiantes</a> | 
            <a href="/profesores">Profesores</a> | 
            <a href="/materias">Materias</a>
        </nav>
        <hr>
    </div>

    <main class="container mt-4">
        @yield('content')
    </main>

</body>
</html>