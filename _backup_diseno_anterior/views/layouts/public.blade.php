<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'change.org')</title>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

<nav class="navbar navbar-expand-lg bg-white border-bottom">
    <div class="container">
        <a class="navbar-brand logo" href="{{ route('home') }}">change.org</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="menu">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Inicio</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('peticiones.index', 'peticiones.show') && request('estado') !== 'aceptada' ? 'active' : '' }}" href="{{ route('peticiones.index') }}">Peticiones</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request('estado') === 'aceptada' ? 'active' : '' }}" href="{{ route('peticiones.index', ['estado' => 'aceptada']) }}">Victorias</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ request()->routeIs('peticiones.create') ? 'active' : '' }}" href="{{ route('peticiones.create') }}">Inicia una petición</a>
                </li>
                @auth
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('peticiones.mine') ? 'active' : '' }}" href="{{ route('peticiones.mine') }}">Mis peticiones</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('peticiones.peticionesfirmadas') ? 'active' : '' }}" href="{{ route('peticiones.peticionesfirmadas') }}">Firmadas</a>
                    </li>
                @endauth
            </ul>

            @auth
                <span class="navbar-text me-3">
                    <i class="bi bi-person-circle"></i> Hola, <strong>{{ Auth::user()->name }}</strong>
                </span>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-dark rounded-pill">Logout</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="btn btn-outline-dark rounded-pill me-2">Login</a>
                <a href="{{ route('register') }}" class="btn btn-rojo">Register</a>
            @endauth
        </div>
    </div>
</nav>

@yield('content')

<footer class="py-4">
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
        <p class="small text-center mt-3 mb-0">© {{ date('Y') }} change.org · Rediseño DIW</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.9/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
