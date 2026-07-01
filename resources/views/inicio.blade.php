<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistema de Gestión Academica</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <style>
        :root {
            --verde-oscuro: #1b4332;   
            --verde-medio: #2d6a4f;    
            --verde-claro: #d8f3dc;    
            --verde-salvia: #74c69d;   
            --gris-fondo: #f8f9fa;
            --texto-principal: #212529;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--gris-fondo);
            color: var(--texto-principal);
        }

        .navbar-custom {
            background-color: var(--verde-oscuro);
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.08);
            padding: 1rem 0;
        }
        .navbar-custom .navbar-brand {
            color: #ffffff;
            font-weight: 700;
            letter-spacing: -0.5px;
        }
        .navbar-custom .nav-link {
            color: rgba(255, 255, 255, 0.85);
            font-weight: 500;
            padding: 0.5rem 1rem;
            border-radius: 6px;
            transition: all 0.2s;
        }
        .navbar-custom .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.1);
        }

        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(27, 67, 50, 0.04);
            background-color: #ffffff;
        }
        .card-header {
            background-color: #ffffff;
            border-bottom: 1px solid rgba(0,0,0,0.05);
            padding: 1.25rem;
            font-weight: 600;
            color: var(--verde-oscuro);
        }

        .table {
            background: #ffffff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 16px rgba(27, 67, 50, 0.02);
        }
        .table th {
            background-color: rgba(45, 106, 79, 0.05);
            color: var(--verde-oscuro);
            font-weight: 600;
            text-transform: uppercase;
            font-size: 0.75rem;
            letter-spacing: 0.5px;
            padding: 1rem;
            border: none;
        }
        .table td {
            padding: 1rem;
            vertical-align: middle;
            border-bottom: 1px solid #f1f3f5;
        }

        .form-control {
            border-radius: 8px;
            border: 1.5px solid #e9ecef;
            padding: 0.6rem 1rem;
            font-size: 0.9rem;
            transition: all 0.2s;
        }
        .form-control:focus {
            border-color: var(--verde-salvia);
            box-shadow: 0 0 0 4px rgba(116, 198, 157, 0.25);
            color: var(--texto-principal);
        }
        .form-label {
            font-weight: 500;
            font-size: 0.85rem;
            color: #495057;
            margin-bottom: 0.4rem;
        }

        .btn-success {
            background-color: var(--verde-medio);
            border-color: var(--verde-medio);
            border-radius: 8px;
            font-weight: 500;
            padding: 0.6rem 1.2rem;
            transition: all 0.2s;
        }
        .btn-success:hover {
            background-color: var(--verde-oscuro);
            border-color: var(--verde-oscuro);
            transform: translateY(-1px);
        }

        .btn-warning {
            background-color: #6b705c;
            border-color: #6b705c;
            color: #ffffff !important;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-warning:hover {
            background-color: #a5a58d;
            border-color: #a5a58d;
            transform: translateY(-1px);
        }

        .btn-danger {
            background-color: #6f1d1b;
            border-color: #6f1d1b;
            color: #ffffff;
            border-radius: 6px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-danger:hover {
            background-color: #bb3e03;
            border-color: #bb3e03;
            transform: translateY(-1px);
        }

        h2 {
            font-weight: 700;
            color: var(--verde-oscuro);
            letter-spacing: -0.5px;
        }
        h3 {
            font-weight: 600;
            font-size: 1.25rem;
            color: var(--verde-medio);
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom mb-4">
        <div class="container">
            <a class="navbar-brand" href="/">SISTEMA DE GESTIÓN ACADÉMICA</a>
            <div class="navbar-nav ms-auto flex-row gap-3 align-items-center">
                <a class="nav-link" href="/">Inicio</a>
                
                {{-- Verifica si el usuario ya inició sesión --}}
                @auth
                    @if(Auth::user()->rol === 'admin')
                        <a class="nav-link" href="/estudiantes">Estudiantes</a>
                        <a class="nav-link" href="/profesores">Profesores</a>
                        <a class="nav-link" href="/materias">Materias</a>
                    @endif
                    
                    <a class="nav-link" style="color: var(--verde-salvia);" href="/dashboard">Mi Panel</a>
                    
                    {{-- Botón de Cerrar Sesión --}}
                    <form method="POST" action="{{ route('logout') }}" class="m-0 p-0">
                        @csrf
                        <button type="submit" class="nav-link bg-transparent border-0" style="cursor: pointer;">Cerrar Sesión</button>
                    </form>
                @else
                    <a class="nav-link btn btn-outline-light btn-sm ms-2" href="/login">Iniciar Sesión</a>
                    <a class="nav-link btn btn-light text-dark btn-sm ms-2" href="/register">Registrarse</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="container">
        @yield('content')
    </main>

</body>
</html>