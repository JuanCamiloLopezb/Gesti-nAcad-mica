@extends('layouts.app')

@section('content')
<div class="container mt-4">
    
    <div class="card p-4 shadow-sm mb-4 border-0" style="border-left: 5px solid var(--verde-medio);">
        <h2 class="mb-0">Hola, <strong>{{ Auth::user()->name }}</strong> 👋</h2>
    </div>

    {{-- ==============================================
         MENÚ DEL ADMINISTRADOR
       ============================================== --}}
    @if(Auth::user()->rol === 'admin')
        <div class="alert alert-success border-0 shadow-sm" style="background-color: var(--verde-claro); color: var(--verde-oscuro);">
            <h4 class="alert-heading font-bold">Rol: Administrador del Sistema</h4>
            <p>Tienes acceso total. Usa los siguientes accesos directos para gestionar la plataforma:</p>
            <hr style="border-color: var(--verde-salvia);">
            <div class="d-flex flex-wrap gap-3 mt-3">
                <a href="/estudiantes" class="btn btn-success">👥 Gestionar Estudiantes</a>
                <a href="/profesores" class="btn btn-success">👨‍🏫 Gestionar Profesores</a>
                <a href="/materias" class="btn btn-success">📚 Gestionar Materias</a>
                {{-- Estos botones los usaremos en el futuro para asignar clases --}}
                </div>
        </div>

    {{-- ==============================================
         MENÚ DEL PROFESOR
       ============================================== --}}
    @elseif(Auth::user()->rol === 'profesor')
        <div class="alert border-0 shadow-sm" style="background-color: #e0f2fe; color: #0369a1;">
            <h4 class="alert-heading font-bold">Rol: Profesor</h4>
            <p>Bienvenido al portal docente. Desde aquí puedes visualizar tu carga académica y gestionar las calificaciones.</p>
            <hr style="border-color: #7dd3fc;">
            <div class="d-flex flex-wrap gap-3 mt-3">
                <a href="/profesor/mis-materias" class="btn text-white shadow-sm" style="background-color: #0284c7; border: none;">📖 Mis Materias Asignadas</a>
                <a href="/profesor/calificar" class="btn shadow-sm" style="background-color: #38bdf8; color: #fff; border: none;">📝 Subir Notas</a>
            </div>
        </div>

    {{-- ==============================================
         MENÚ DEL ESTUDIANTE
       ============================================== --}}
    @elseif(Auth::user()->rol === 'estudiante')
        <div class="alert border-0 shadow-sm" style="background-color: #fef3c7; color: #b45309;">
            <h4 class="alert-heading font-bold">Rol: Estudiante</h4>
            <p>Bienvenido a tu portal estudiantil. Aquí puedes consultar tu información académica.</p>
            <hr style="border-color: #fcd34d;">
            <div class="d-flex flex-wrap gap-3 mt-3">
                <a href="/estudiante/mis-notas" class="btn text-dark shadow-sm" style="background-color: #f59e0b; border: none; font-weight: 500;">📊 Mi Boletín de Notas</a>
                <a href="/estudiante/mis-materias" class="btn bg-white text-dark border-warning shadow-sm" style="font-weight: 500;">📋 Materias Matriculadas</a>
            </div>
        </div>
    @endif

</div>
@endsection