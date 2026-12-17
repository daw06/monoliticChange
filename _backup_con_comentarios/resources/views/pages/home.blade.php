@extends('layouts.public')

@section('title', 'change.org - Inicio')

@section('content')
    <main class="fondo-inicio pb-5">
        <div class="container text-center pt-5">

            <!-- Hero -->
            <h1 class="titulo-hero mt-4">El cambio<br>comienza aquí<span class="punto-rojo">.</span></h1>
            <p class="fs-5 fw-medium">Te ayudaremos a lograr el cambio que quieres ver.</p>

            <!-- Buscador / iniciar petición -->
            <h2 class="fs-5 fw-bold mt-5 mb-3">Iniciar una petición para...</h2>
            <form action="{{ route('peticiones.index') }}" method="GET" class="caja-peticion mx-auto text-start p-2">
                <textarea name="q" class="form-control fs-6" rows="3" placeholder="Es muy difícil moverse en silla de ruedas por Toledo"></textarea>
                <button type="submit" class="btn btn-amarillo btn-flecha" aria-label="Buscar"><i class="bi bi-arrow-right fs-5"></i></button>
            </form>
            <a href="{{ route('peticiones.create') }}" class="d-inline-block mt-3 text-white">Ya tengo el borrador de mi petición <i class="bi bi-arrow-right"></i></a>

            <!-- Peticiones destacadas -->
            <h2 class="fs-3 fw-bold mt-5 pt-4 mb-4">Conoce a personas reales que están transformando sus comunidades.</h2>

            <div class="text-start">
                @include('peticiones._alertas')
            </div>

            <div class="row row-cols-2 row-cols-md-3 row-cols-lg-5 g-4 justify-content-center">
                @forelse ($destacadas as $peticion)
                    @php $imagen = $peticion->imagenUrl(400, 400); @endphp
                    <div class="col">
                        <a href="{{ route('peticiones.show', $peticion->id) }}" class="tarjeta-persona d-block text-white text-decoration-none">
                            @if ($imagen)
                                <img src="{{ $imagen }}" alt="{{ $peticion->titulo }}" loading="lazy">
                            @else
                                <div class="circulo-sin-imagen mx-auto"><i class="bi bi-megaphone"></i></div>
                            @endif
                            <div class="etiqueta-firmas">
                                <strong>{{ $peticion->estado === 'aceptada' ? 'Victory!' : 'Trending!' }}</strong><br>
                                {{ number_format($peticion->firmantes, 0, ',', '.') }} firmas
                            </div>
                            <p class="small mt-2 mb-0 px-2 titulo-corto">{{ $peticion->titulo }}</p>
                        </a>
                    </div>
                @empty
                    <p class="texto-suave">Todavía no hay peticiones.</p>
                @endforelse
            </div>

            <a href="{{ route('peticiones.index') }}" class="btn btn-borde mt-5">Ver todas las peticiones</a>
        </div>
    </main>
@endsection
