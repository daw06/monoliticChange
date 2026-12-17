@extends('layouts.public')

@section('title', 'change.org - ' . $peticion->titulo)

@section('content')
    @php
        $imagen = $peticion->imagenUrl(1200, 600);
        $objetivo = \App\Models\Peticione::OBJETIVO_FIRMAS;
        $porcentaje = min(100, round($peticion->firmantes * 100 / $objetivo));
    @endphp
    <main class="container-xl py-4">
        @include('peticiones._alertas')

        <section class="cabecera-peticion">
            @if ($imagen)
                <div class="imagen" style="background-image: url('{{ $imagen }}')"></div>
            @else
                <div class="imagen imagen-vacia"><i class="bi bi-megaphone"></i></div>
            @endif
            <div class="degradado"></div>

            <div class="row g-0 position-relative contenido">
                <div class="col-lg-8 d-flex flex-column justify-content-end p-4 p-lg-5">
                    <div class="mb-3">
                        @if ($peticion->estado === 'aceptada')
                            <span class="badge bg-success">Victoria</span>
                        @endif
                        @if ($peticion->categoria)
                            <span class="badge badge-categoria">{{ $peticion->categoria->nombre }}</span>
                        @endif
                    </div>
                    <div class="raya-roja mb-4"></div>
                    <h1 class="titulo-peticion">{{ $peticion->titulo }}</h1>
                </div>

                <div class="col-lg-4 p-4">
                    <aside class="panel-firma p-4">
                        <div class="text-center border-bottom border-secondary pb-3 mb-3">
                            <div class="contador">{{ number_format($peticion->firmantes, 0, ',', '.') }} <i class="bi bi-patch-check-fill fs-5 align-top"></i></div>
                            <span>Firmas de {{ number_format($objetivo, 0, ',', '.') }}</span>
                            <div class="progress mt-2" role="progressbar" style="height: 6px">
                                <div class="progress-bar" style="width: {{ $porcentaje }}%"></div>
                            </div>
                        </div>

                        <h2 class="fs-4 fw-bold mb-3">Firma esta petición</h2>

                        @auth
                            <div class="usuario-firma d-flex align-items-center p-3 mb-4">
                                <span class="avatar avatar-sm me-2">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 1)) }}</span>
                                <strong class="flex-grow-1 text-truncate">{{ Auth::user()->name }}</strong>
                                <i class="bi bi-pencil"></i>
                            </div>

                            @if ($firmada)
                                <button type="button" class="btn btn-success w-100 py-3 fs-5 fw-bold mb-2" disabled><i class="bi bi-check-circle me-2"></i>Ya has firmado</button>
                            @else
                                <form method="POST" action="{{ route('peticiones.firmar', $peticion->id) }}">
                                    @csrf
                                    <button type="submit" class="btn btn-amarillo w-100 py-3 fs-5 mb-2"><i class="bi bi-pen me-2"></i>Firma la petición</button>
                                </form>
                            @endif

                            @if ($peticion->user_id === Auth::id())
                                <a href="{{ route('peticiones.edit', $peticion->id) }}" class="btn btn-borde w-100 mt-2">Editar</a>
                            @endif
                        @else
                            <a href="{{ route('login') }}" class="btn btn-amarillo w-100 py-3 fs-5 mb-2"><i class="bi bi-pen me-2"></i>Inicia sesión para firmar</a>
                        @endauth

                        <a href="{{ route('peticiones.index') }}" class="btn btn-borde w-100 mt-2">Volver a peticiones</a>
                    </aside>
                </div>
            </div>
        </section>

        @php $fotos = $peticion->imagenesUrls(); @endphp
        @if (count($fotos) > 1)
            <section class="row mt-4">
                <div class="col-lg-8 offset-lg-1">
                    <div id="carrusel-peticion" class="carousel slide carrusel-peticion">
                        <div class="carousel-indicators">
                            @foreach ($fotos as $foto)
                                <button type="button" data-bs-target="#carrusel-peticion" data-bs-slide-to="{{ $loop->index }}" class="{{ $loop->first ? 'active' : '' }}"></button>
                            @endforeach
                        </div>
                        <div class="carousel-inner">
                            @foreach ($fotos as $foto)
                                <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                    <img src="{{ $foto }}" class="d-block w-100" alt="Imagen {{ $loop->iteration }} de la petición">
                                </div>
                            @endforeach
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#carrusel-peticion" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#carrusel-peticion" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                        </button>
                    </div>
                </div>
            </section>
        @endif

        <section class="row mt-4">
            <div class="col-lg-8 offset-lg-1">
                <div class="caja-progreso p-3 row g-3 align-items-center mx-0">
                    <div class="col-md-7">
                        <div class="interior p-3">
                            <span class="badge badge-progreso mb-3">Progreso de la petición</span>
                            <p class="fs-5 fw-bold mb-0">
                                <i class="bi bi-graph-up-arrow me-2"></i>
                                @if ($peticion->estado === 'aceptada')
                                    ¡Petición ganada!
                                @else
                                    Ganando impulso{{ $peticion->categoria ? ' en ' . $peticion->categoria->nombre : '' }}
                                @endif
                            </p>
                        </div>
                    </div>
                    <div class="col-6 col-md-2 offset-md-1">
                        <p class="mb-2">Publicada</p>
                        <p class="fs-5 fw-bold mb-0">{{ $peticion->created_at?->format('d/m/Y') }}</p>
                    </div>
                    <div class="col-6 col-md-2">
                        <p class="mb-2">Estado</p>
                        <p class="fs-5 fw-bold mb-0">{{ ucfirst($peticion->estado) }}</p>
                    </div>
                </div>
            </div>
        </section>

        <section class="row mt-5">
            <div class="col-lg-8 offset-lg-1">
                <p class="texto-suave">
                    Creada por <strong class="text-white">{{ $peticion->user->name ?? 'Anónimo' }}</strong>
                    · Dirigida a <strong class="text-white">{{ $peticion->destinatario }}</strong>
                </p>
                <h3 class="fw-bold mt-4">El problema</h3>
                <p class="fs-5">{!! nl2br(e($peticion->descripcion)) !!}</p>
                <p><strong>Comparte esta petición.</strong> Cuantas más firmas, más fácil será que nos escuchen.</p>
            </div>
        </section>
    </main>
@endsection
