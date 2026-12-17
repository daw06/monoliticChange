@extends('layouts.admin')

@section('content')
    <section class="portada">
        <div class="container">
            <h1>Mis peticiones</h1>
            <p class="text-secondary">Las peticiones que has creado. Desde aquí puedes editarlas o borrarlas.</p>
            <a href="{{ route('admin.peticiones.create') }}" class="btn btn-rojo">Inicia una petición</a>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            @include('peticiones._alertas')

            <div class="row">
                @forelse ($peticiones as $peticion)
                    @php
                        $imagen = $peticion->imagenUrl(600, 400);
                        $porcentaje = min(100, round($peticion->firmantes * 100 / \App\Models\Peticione::OBJETIVO_FIRMAS));
                    @endphp
                    <div class="col-12 col-md-6 col-lg-4 mb-4">
                        <div class="card tarjeta-peticion h-100">
                            @php $fotos = $peticion->imagenesUrls(); @endphp
                            @if (count($fotos) > 1)
                                <div id="carrusel-{{ $peticion->id }}" class="carousel slide">
                                    <div class="carousel-inner">
                                        @foreach ($fotos as $foto)
                                            <div class="carousel-item {{ $loop->first ? 'active' : '' }}">
                                                <img src="{{ $foto }}" class="card-img-top d-block w-100" alt="{{ $peticion->titulo }}" loading="lazy">
                                            </div>
                                        @endforeach
                                    </div>
                                    <button class="carousel-control-prev" type="button" data-bs-target="#carrusel-{{ $peticion->id }}" data-bs-slide="prev">
                                        <span class="carousel-control-prev-icon"></span>
                                    </button>
                                    <button class="carousel-control-next" type="button" data-bs-target="#carrusel-{{ $peticion->id }}" data-bs-slide="next">
                                        <span class="carousel-control-next-icon"></span>
                                    </button>
                                </div>
                            @elseif ($imagen)
                                <img src="{{ $imagen }}" class="card-img-top" alt="{{ $peticion->titulo }}" loading="lazy">
                            @else
                                <div class="sin-imagen"><i class="bi bi-megaphone"></i></div>
                            @endif
                            <div class="card-body d-flex flex-column">
                                <div class="mb-2">
                                    @if ($peticion->estado === 'aceptada')
                                        <span class="badge bg-success">Victoria</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pendiente</span>
                                    @endif
                                    @if ($peticion->categoria)
                                        <span class="badge badge-categoria">{{ $peticion->categoria->nombre }}</span>
                                    @endif
                                </div>
                                <h5 class="card-title fw-bold">{{ $peticion->titulo }}</h5>
                                <div class="progress mb-2" role="progressbar">
                                    <div class="progress-bar" style="width: {{ $porcentaje }}%"></div>
                                </div>
                                <p class="small texto-suave">
                                    {{ number_format($peticion->firmantes, 0, ',', '.') }} de {{ number_format(\App\Models\Peticione::OBJETIVO_FIRMAS, 0, ',', '.') }} firmas
                                </p>
                                <a href="{{ route('admin.peticiones.show', $peticion->id) }}" class="btn btn-amarillo w-100 mt-auto">Ver petición</a>
                                <div class="d-flex gap-2 mt-2">
                                    <a href="{{ route('admin.peticiones.edit', $peticion->id) }}" class="btn btn-borde w-50">Editar</a>
                                    <form method="POST" action="{{ route('admin.peticiones.delete', $peticion->id) }}" class="w-50"
                                          onsubmit="return confirm('¿Seguro que quieres borrar esta petición?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-outline-danger w-100 fw-bold">Borrar</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="text-secondary">Todavía no has creado ninguna petición.</p>
                @endforelse
            </div>

            <nav>
                {{ $peticiones->links() }}
            </nav>
        </div>
    </section>
@endsection
