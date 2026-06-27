@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Editar Materia</h2>
    <hr>

    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h4>Modificar Datos de la Materia</h4>
                </div>
                <div class="card-body">
                    <form action="/materias/actualizar/{{ $materia->id }}" method="POST">
                        @csrf
                        @method('PUT') 

                        <div class="mb-3">
                            <label class="form-label">Nombre de la Materia</label>
                            <input type="text" class="form-control" name="nombre" value="{{ $materia->nombre }}" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Créditos</label>
                            <input type="number" class="form-control" name="creditos" value="{{ $materia->creditos }}" required>
                        </div>

                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">Actualizar Materia</button>
                            <a href="/materias" class="btn btn-secondary">Cancelar</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection