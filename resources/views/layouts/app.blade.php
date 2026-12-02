<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('template_title', 'MR CHESS') | MR CHESS</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <style>
        body { background-color: #f8f9fa; }
        .navbar-brand img { height: 40px; border-radius: 50%; }
        .sidebar { min-height: calc(100vh - 56px); background: #212529; }
        .sidebar .nav-link { color: #adb5bd; }
        .sidebar .nav-link:hover, .sidebar .nav-link.active { color: #fff; background: rgba(255,255,255,0.1); border-radius: 6px; }
        .sidebar .nav-link i { margin-right: 8px; }
        .sidebar .nav-section { color: #6c757d; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; padding: 1rem 1rem 0.25rem; }
        .main-content { padding: 1.5rem; }
        .card { border: none; box-shadow: 0 1px 4px rgba(0,0,0,.08); }
        .card-header { font-weight: 600; background: #fff; border-bottom: 1px solid #e9ecef; }
        .table th { font-weight: 600; font-size: 0.85rem; color: #495057; }
        footer { background: #212529; color: #adb5bd; }
        .btn-orange { background-color: #e67e22; color: #fff; border-color: #e67e22; }
        .btn-orange:hover { background-color: #d35400; color: #fff; }
    </style>
</head>
<body>

    <!-- NAVBAR -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark px-3">
        <a class="navbar-brand d-flex align-items-center gap-2" href="{{ route('empleados.index') }}">
            <span class="fw-bold text-warning">♟ MR CHESS</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarTop">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarTop">
            <ul class="navbar-nav ms-auto align-items-center">
                @auth
                    <li class="nav-item d-flex align-items-center me-2">
                        <span class="text-light me-2">
                            <i class="bi bi-person-circle"></i> {{ Auth::user()->name }}
                        </span>
                        @if(Auth::user()->isAdmin())
                            <span class="badge bg-warning text-dark">Docente (Admin)</span>
                        @else
                            <span class="badge bg-info text-dark">Estudiante (Solo Lectura)</span>
                        @endif
                    </li>
                    <li class="nav-item">
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn btn-sm btn-outline-warning ms-2">
                                <i class="bi bi-box-arrow-right"></i> Salir
                            </button>
                        </form>
                    </li>
                @endauth
                @guest
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('login') }}">Iniciar Sesión</a>
                    </li>
                @endguest
            </ul>
        </div>
    </nav>

    <div class="d-flex">
        <!-- SIDEBAR -->
        <div class="sidebar d-none d-md-block" style="width: 220px; min-width: 220px;">
            <nav class="p-2">
                <span class="nav-section">Academia</span>
                <ul class="nav flex-column mb-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('empleados.*') ? 'active' : '' }}" href="{{ route('empleados.index') }}">
                            <i class="bi bi-person-badge"></i> Empleados
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('estudiantes.*') ? 'active' : '' }}" href="{{ route('estudiantes.index') }}">
                            <i class="bi bi-people"></i> Estudiantes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('clases.*') ? 'active' : '' }}" href="{{ route('clases.index') }}">
                            <i class="bi bi-journal-bookmark"></i> Clases
                        </a>
                    </li>
                </ul>
                <span class="nav-section">Seguimiento</span>
                <ul class="nav flex-column mb-2">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('aprendizajes.*') ? 'active' : '' }}" href="{{ route('aprendizajes.index') }}">
                            <i class="bi bi-book"></i> Aprendizaje
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('asistencia-tareas.*') ? 'active' : '' }}" href="{{ route('asistencia-tareas.index') }}">
                            <i class="bi bi-check2-square"></i> Asistencia/Tarea
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('pagos.*') ? 'active' : '' }}" href="{{ route('pagos.index') }}">
                            <i class="bi bi-currency-dollar"></i> Pagos
                        </a>
                    </li>
                </ul>
            </nav>
        </div>

        <!-- CONTENIDO PRINCIPAL -->
        <div class="main-content flex-grow-1">

            {{-- Mensajes Flash --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="bi bi-exclamation-triangle"></i> {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger">
                    <strong><i class="bi bi-exclamation-circle"></i> Se encontraron errores:</strong>
                    <ul class="mb-0 mt-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>
    </div>

    <footer class="text-center py-3 mt-4">
        <small>MR CHESS &mdash; Academia de Ajedrez &mdash; Laravel 12 &mdash; {{ date('Y') }}</small>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
