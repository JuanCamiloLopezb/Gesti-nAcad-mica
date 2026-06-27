@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Editar Profesor</h2>
    <hr>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Modificar Datos del Profesor</h4>
                </div>
                <div class="card-body">
                    <form action="/profesores/actualizar/{{ $profesor->id }}" method="POST">
                        @csrf
                        @method('PUT') 

                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" value="{{ $profesor->nombre }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Apellido</label>
                            <input type="text" class="form-control" name="apellido" value="{{ $profesor->apellido }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correo Electrónico</label>
                            <input type="email" class="form-control" name="correo" value="{{ $profesor->correo }}" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Actualizar Profesor</button>
                            <a href="/profesores" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection