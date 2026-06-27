@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Editar Estudiante</h2>
    <hr>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Editar Datos del Estudiante</h4>
                </div>
                <div class="card-body">
                    <form action="/estudiantes/actualizar/{{ $estudiante->id }}" method="POST">
                        @csrf
                        
                        @method('PUT') 

                        <div class="mb-3">
                            <label class="form-label">Nombre</label>
                            <input type="text" class="form-control" name="nombre" value="{{ $estudiante->nombre }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Apellido</label>
                            <input type="text" class="form-control" name="apellido" value="{{ $estudiante->apellido }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Correo</label>
                            <input type="email" class="form-control" name="correo" value="{{ $estudiante->correo }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Programa</label>
                            <input type="text" class="form-control" name="programa" value="{{ $estudiante->programa }}" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Actualizar Estudiante</button>
                            <a href="/estudiantes" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection