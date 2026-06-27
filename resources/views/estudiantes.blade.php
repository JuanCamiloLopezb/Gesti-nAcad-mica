@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Gestión de Estudiantes</h2>
    <hr>

    <div class="row">
        <div class="col-md-7">
            <h3>Estudiantes Registrados</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Correo</th>
                        <th>Programa</th>
                        <th style="width: 160px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($estudiantes as $estudiante)
                    <tr>
                        <td>{{ $estudiante->nombre }}</td>
                        <td>{{ $estudiante->apellido }}</td>
                        <td>{{ $estudiante->correo }}</td>
                        <td>{{ $estudiante->programa }}</td>
                        <td>
                            <a href="/estudiantes/editar/{{ $estudiante->id }}" class="btn btn-warning btn-sm">Editar</a>
                            <a href="/estudiantes/eliminar/{{ $estudiante->id }}" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este estudiante?')">Eliminar</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="col-md-5">
            <div class="card">
                <div class="card-header">
                    <h4>Crear Nuevo Estudiante</h4>
                </div>
                <div class="card-body">
                    <form action="/estudiantes/guardar" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Apellido</label>
                            <input type="text" class="form-control" name="apellido" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correo</label>
                            <input type="email" class="form-control" name="correo" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Programa</label>
                            <input type="text" class="form-control" name="programa" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Guardar Estudiante</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection