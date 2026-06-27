<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Materias</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-9ndCyUaIbzAi2FUVXJi0CjmCapSmO7SnpJef0486qhLnuZ2cdeRhO02iuK6FUUVM" crossorigin="anonymous">
</head>
<body>
    <h1>LISTADO DE MATERIAS</h1>

<hr>

<a href="/">Inicio</a> | 
<a href="/estudiantes">Estudiantes</a> | 
<a href="/profesores">Profesores</a>

</hr>

<h2>Listado de Materias</h2>
<div class="container mt-4">
    <h2>Gestión de Materias</h2>
    <hr>

    <div class="row">
        
       
        <div class="col-md-7">
            <h3>Materias Registradas</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Creditos</th>
                    </tr>
                </thead>
                <tbody>
                    
                    @foreach($materias as $materia)
                    <tr>
                        <td>{{ $materia->nombre }}</td>
                        <td>{{ $materia->creditos }}</td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        
        <div class="col-md-5">
            <div class="card">
                <div class="card-header">
                    <h4>Crear Nueva Materia</h4>
                </div>
                <div class="card-body">
                    <form action="/materias/guardar" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Creditos</label>
                            <input type="number" class="form-control" name="creditos" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Guardar Materia</button>
                        <button type="reset" class="btn btn-secondary w-100 mt-2">Actualizar</button>
                        <button type="delete" class="btn btn-danger w-100 mt-2">Eliminar</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>