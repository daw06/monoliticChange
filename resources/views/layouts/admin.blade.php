<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Panel de Administración</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
</head>
<body>
<div id="app">
    <!-- Barra de navegación -->
    <nav class="navbar navbar-change">
        <div class="container-fluid px-4">
            <a class="navbar-brand logo" href="{{ url('/') }}">change.org</a>
            <a class="btn btn-borde" href="{{ url('/') }}"><i class="bi bi-arrow-left"></i> Volver a Inicio</a>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            <!-- Menú lateral -->
            <nav id="sidebar" class="col-md-3 col-lg-2 sidebar-admin">
                <p class="texto-suave small text-uppercase fw-bold px-2 mb-2">Administración</p>
                <ul class="nav flex-column gap-1">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.peticiones.*') ? 'active' : '' }}" href="{{ route('admin.peticiones.index') }}">
                            <i class="bi bi-megaphone"></i> Peticiones
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.categorias.*') ? 'active' : '' }}" href="{{ Route::has('admin.categorias.index') ? route('admin.categorias.index') : '#' }}">
                            <i class="bi bi-tags"></i> Categorías
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('admin.users.*') ? 'active' : '' }}" href="{{ Route::has('admin.users.index') ? route('admin.users.index') : '#' }}">
                            <i class="bi bi-people"></i> Usuarios
                        </a>
                    </li>
                </ul>
            </nav>

            <!-- Contenido principal -->
            <main class="col-md-9 col-lg-10 px-md-5 py-4">
                @yield('content')
            </main>
        </div>
    </div>
</div>
@stack('scripts')
</body>
</html>
