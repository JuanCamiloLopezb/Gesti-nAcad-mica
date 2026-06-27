@extends('layouts.app')

@section('content')
    <h2>Gestión de Profesores</h2>
    <hr>

    <div class="row">
        <div class="col-md-7">
            <h3>Profesores Registrados</h3>
            <table class="table table-striped">
                <thead>
                    <tr>
                        <th>Nombre</th>
                        <th>Apellido</th>
                        <th>Correo</th>
                        <th style="width: 160px;">Acciones</th> </tr>
                </thead>
                <tbody>
                    @foreach($profesores as $profesor)
                    <tr>
                        <td>{{ $profesor->nombre }}</td>
                        <td>{{ $profesor->apellido }}</td>
                        <td>{{ $profesor->correo }}</td>
                        <td>
                            <a href="/profesores/editar/{{ $profesor->id }}" class="btn btn-warning btn-sm">Editar</a>
                            <a href="/profesores/eliminar/{{ $profesor->id }}" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar este profesor?')">Eliminar</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="col-md-5">
            <div class="card">
                <div class="card-header"><h4>Crear Nuevo Profesor</h4></div>
                <div class="card-body">
                    <form action="/profesores/guardar" method="POST">
                        @csrf
                        <div class="mb-3"><label>Nombre</label><input type="text" name="nombre" class="form-control" required></div>
                        <div class="mb-3"><label>Apellido</label><input type="text" name="apellido" class="form-control" required></div>
                        <div class="mb-3"><label>Correo</label><input type="email" name="correo" class="form-control" required></div>
                        <button type="submit" class="btn btn-success w-100">Guardar Profesor</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection