<!DOCTYPE html>
<html lang="es" data-bs-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'change.org')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Figtree:wght@400;500;700;800&display=swap">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}?v={{ filemtime(public_path('css/style.css')) }}">
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-change">
    <div class="container">
        <a class="navbar-brand logo" href="{{ route('home') }}">change.org</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu" aria-controls="menu" aria-expanded="false" aria-label="Abrir menú">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto ms-lg-4">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('peticiones.mine') ? 'active' : '' }}" href="{{ route('peticiones.mine') }}">Mis peticiones</a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('peticiones.peticionesfirmadas') ? 'active' : '' }}" href="{{ route('peticiones.peticionesfirmadas') }}">Firmadas</a>
                    </li>
                @endauth
                <li class="nav-item">
                    <a class="nav-link" href="#">Programa de socios/as</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('peticiones.index', 'peticiones.show') ? 'active' : '' }}" href="{{ route('peticiones.index') }}"><i class="bi bi-search me-2"></i>Buscar</a>
                </li>
            </ul>

            <div class="d-flex flex-wrap align-items-center gap-4">
                @auth
                    @if (Auth::user()->role == 2)
                        <a href="{{ route('admin.home') }}" class="btn btn-amarillo"><i class="bi bi-shield-lock me-1"></i>Panel admin</a>
                    @endif
                @endauth
                <a href="{{ route('peticiones.create') }}" class="btn btn-borde">Inicia una petición</a>

                @auth
                    <div class="dropdown">
                        <button class="avatar border-0" type="button" data-bs-toggle="dropdown" aria-expanded="false" title="{{ Auth::user()->name }}">
                            {{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><span class="dropdown-item-text">Hola, <strong>{{ Auth::user()->name }}</strong></span></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="{{ route('peticiones.peticionesfirmadas') }}"><i class="bi bi-pen me-2"></i>Peticiones firmadas</a></li>
                            <li><a class="dropdown-item" href="{{ route('dashboard') }}"><i class="bi bi-speedometer2 me-2"></i>Panel</a></li>
                            <li><a class="dropdown-item" href="{{ route('profile.edit') }}"><i class="bi bi-person me-2"></i>Mi perfil</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item"><i class="bi bi-box-arrow-right me-2"></i>Salir</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="nav-link nav-entrar">Entrar</a>
                @endauth
            </div>
        </div>
    </div>
</nav>

@yield('content')

<footer class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-6 mb-3">
                <p class="logo mb-1">change.org</p>
                <p class="small mb-0">La plataforma de peticiones de la gente.</p>
            </div>
            <div class="col-6 col-md-3">
                <a href="{{ route('home') }}" class="d-block">Inicio</a>
                <a href="{{ route('peticiones.index') }}" class="d-block">Peticiones</a>
            </div>
            <div class="col-6 col-md-3">
                <a href="#" class="d-block"><i class="bi bi-instagram"></i> Instagram</a>
                <a href="#" class="d-block"><i class="bi bi-twitter-x"></i> X</a>
            </div>
        </div>
        <p class="small text-center mt-4 mb-0">© {{ date('Y') }} change.org · Rediseño DIW</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
