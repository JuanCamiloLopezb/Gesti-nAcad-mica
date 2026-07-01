<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SistemaController;
use App\Http\Controllers\ProfileController;

// La página de inicio (Pública)
Route::get('/', [SistemaController::class, 'inicio']);

// Dashboard
Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

// ==========================================
// ZONA PROTEGIDA: SOLO PARA EL ADMINISTRADOR
// ==========================================
Route::middleware(['auth', 'rol:admin'])->group(function () { // <--- EN LA LÍNEA 17 SE ABRE ESTA LLAVE
    
    // ESTUDIANTES
    Route::get('/estudiantes', [SistemaController::class, 'estudiantes']);
    Route::get('/estudiantes/crear', [SistemaController::class, 'crearEstudiante']);
    Route::post('/estudiantes/guardar', [SistemaController::class, 'guardarEstudiante']);
    Route::get('/estudiantes/editar/{id}', [SistemaController::class, 'editarEstudiante']);
    Route::put('/estudiantes/actualizar/{id}', [SistemaController::class, 'actualizarEstudiante']);
    Route::get('/estudiantes/eliminar/{id}', [SistemaController::class, 'eliminarEstudiante']);

    // PROFESORES
    Route::get('/profesores', [SistemaController::class, 'profesores']);
    Route::get('/profesores/crear', [SistemaController::class, 'crearProfesor']);
    Route::post('/profesores/guardar', [SistemaController::class, 'guardarProfesor']);
    Route::get('/profesores/editar/{id}', [SistemaController::class, 'editarProfesor']);
    Route::put('/profesores/actualizar/{id}', [SistemaController::class, 'actualizarProfesor']);
    Route::get('/profesores/eliminar/{id}', [SistemaController::class, 'eliminarProfesor']);

    // MATERIAS
    Route::get('/materias', [SistemaController::class, 'materias']);
    Route::get('/materias/crear', [SistemaController::class, 'crearMateria']);
    Route::post('/materias/guardar', [SistemaController::class, 'guardarMateria']);
    Route::get('/materias/editar/{id}', [SistemaController::class, 'editarMateria']);
    Route::put('/materias/actualizar/{id}', [SistemaController::class, 'actualizarMateria']);
    Route::get('/materias/eliminar/{id}', [SistemaController::class, 'eliminarMateria']);

}); // <--- ¡ESTE ES EL CIERRE QUE TE FALTA! Agrégalo aquí.

// Rutas de Perfil que necesita Breeze
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';