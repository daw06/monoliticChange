@extends('layouts.public')

@section('title', 'change.org - Peticiones')

@section('content')
    <main class="container py-5">

        <!-- Cabecera y buscador -->
        <section class="text-center mt-4">
            <h1 class="titulo-seccion">{{ request('estado') === 'aceptada' ? 'Victorias' : 'Descubre tu próxima causa' }}</h1>
            <p class="fs-4">Explora millones de peticiones y encuentra las que te interesan</p>
            <form action="{{ route('peticiones.index') }}" method="GET" class="buscador row g-2 justify-content-center mt-4">
                @if (request('categoria'))
                    <input type="hidden" name="categoria" value="{{ request('categoria') }}">
                @endif
                <div class="col-12 col-md-8">
                    <div class="input-group">
                        <span class="input-group-text"><i class="bi bi-search"></i></span>
                        <input type="search" name="q" value="{{ request('q') }}" class="form-control border-start-0 fs-5" placeholder="Buscar peticiones">
                    </div>
                </div>
                <div class="col-12 col-md-auto">
                    <button type="submit" class="btn btn-amarillo fs-5 px-4 h-100 w-100">Buscar</button>
                </div>
            </form>
        </section>

        <!-- Explorar -->
        <section class="mt-5 pt-3">
            <h2 class="fs-3 fw-bold mb-4">Explorar</h2>
            <div class="row g-4">
                <div class="col-md-4">
                    <a href="{{ route('peticiones.index') }}" class="tarjeta-explorar d-block text-white text-decoration-none">
                        <i class="bi bi-map"></i><p class="mt-2 mb-0">Cerca de ti</p>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('peticiones.index') }}" class="tarjeta-explorar d-block text-white text-decoration-none">
                        <i class="bi bi-graph-up-arrow"></i><p class="mt-2 mb-0">Populares</p>
                    </a>
                </div>
                <div class="col-md-4">
                    <a href="{{ route('peticiones.index', ['estado' => 'aceptada']) }}" class="tarjeta-explorar d-block text-white text-decoration-none {{ request('estado') === 'aceptada' ? 'activa' : '' }}">
                        <i class="bi bi-flag"></i><p class="mt-2 mb-0">Victorias</p>
                    </a>
                </div>
            </div>
        </section>

        <!-- Temas (categorías) -->
        <section class="mt-5">
            <h2 class="fs-3 fw-bold mb-4">Temas</h2>
            <div class="d-flex flex-wrap gap-2">
                <a href="{{ route('peticiones.index', request()->except('categoria', 'page')) }}"
                   class="btn btn-tema {{ request('categoria') ? '' : 'activo' }}">Todas</a>
                @foreach ($categorias as $categoria)
                    <a href="{{ route('peticiones.index', array_merge(request()->except('page'), ['categoria' => $categoria->id])) }}"
                       class="btn btn-tema {{ request('categoria') == $categoria->id ? 'activo' : '' }}">{{ $categoria->nombre }}</a>
                @endforeach
            </div>
        </section>

        <!-- Resultados -->
        <section class="mt-5">
            @include('peticiones._alertas')

            <h2 class="fs-3 fw-bold mb-4">Peticiones</h2>
            <div class="row">
                @forelse ($peticiones as $peticion)
                    @include('peticiones._card')
                @empty
                    <p class="texto-suave">No hay peticiones que coincidan.</p>
                @endforelse
            </div>

            <nav>
                {{ $peticiones->links() }}
            </nav>
        </section>
    </main>
@endsection
