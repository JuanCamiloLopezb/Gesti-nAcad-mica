@extends('layouts.app')

@section('content')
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
                        <th>Créditos</th>
                        <th style="width: 160px;">Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($materias as $materia)
                    <tr>
                        <td>{{ $materia->nombre }}</td>
                        <td>{{ $materia->creditos }}</td>
                        <td>
                            <a href="/materias/editar/{{ $materia->id }}" class="btn btn-warning btn-sm">Editar</a>
                            <a href="/materias/eliminar/{{ $materia->id }}" class="btn btn-danger btn-sm" onclick="return confirm('¿Seguro que deseas eliminar esta materia?')">Eliminar</a>
                        </td>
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
                            <label class="form-label">Nombre de la Materia</label>
                            <input type="text" class="form-control" name="nombre" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Créditos</label>
                            <input type="number" class="form-control" name="creditos" required>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Guardar Materia</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection