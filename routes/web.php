<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\SistemaController;

Route::get('/', [SistemaController::class, 'inicio']);

//R. Estudiante
Route::get('/estudiantes', [SistemaController::class, 'estudiantes']);
Route::get('/estudiantes/crear', [SistemaController::class, 'crearEstudiante']);
Route::post('/estudiantes/guardar', [SistemaController::class, 'guardarEstudiante']);

//R. Profesor
Route::get('/profesores', [SistemaController::class, 'profesores']);
Route::get('/profesores/crear', [SistemaController::class, 'crearProfesor']);
Route::post('/profesores/guardar', [SistemaController::class, 'guardarProfesor']);

//R. Materias
Route::get('/materias', [SistemaController::class, 'materias']);
Route::get('/materias/crear', [SistemaController::class, 'crearMateria']);
Route::post('/materias/guardar', [SistemaController::class, 'guardarMateria']);
Route::get('/materias/editar/{id}', [SistemaController::class, 'editarMateria']);
Route::post('/materias/eliminar/{id}', [SistemaController::class, 'eliminarMateria']);