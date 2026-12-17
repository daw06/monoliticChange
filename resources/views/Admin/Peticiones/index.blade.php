@extends('layouts.admin')
@section('content')
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 mb-4">
        <h1 class="titulo-admin mb-0">Peticiones creadas</h1>
        <a href="{{ route('admin.peticiones.create') }}" class="btn btn-amarillo">
            <i class="bi bi-plus-lg"></i> Agregar petición
        </a>
    </div>

    @include('peticiones._alertas')

    @foreach($peticiones as $peticion)
        @php
            $imagen = $peticion->imagenUrl(400, 300);
            $porcentaje = min(100, round($peticion->firmantes * 100 / \App\Models\Peticione::OBJETIVO_FIRMAS));
        @endphp
        <div class="card tarjeta-admin mb-3">
            <div class="row g-0">
                <div class="col-md-3">
                    @php $fotos = $peticion->imagenesUrls(); @endphp
                    @if (count($fotos) > 1)
                        <div id="carrusel-{{ $peticion->id }}" class="carousel slide h-100">
                            <div class="carousel-inner h-100">
                                @foreach ($fotos as $foto)
                                    <div class="carousel-item h-100 {{ $loop->first ? 'active' : '' }}">
                                        <img src="{{ $foto }}" class="imagen-admin d-block w-100" alt="{{ $peticion->titulo }}" loading="lazy">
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
                        <img src="{{ $imagen }}" class="imagen-admin" alt="{{ $peticion->titulo }}" loading="lazy">
                    @else
                        <div class="sin-imagen imagen-admin"><i class="bi bi-megaphone"></i></div>
                    @endif
                </div>

                <div class="col-md-9">
                    <div class="card-body p-4">
                        <div class="mb-2">
                            @if ($peticion->estado === 'aceptada')
                                <span class="badge bg-success">Aceptada</span>
                            @else
                                <span class="badge bg-warning text-dark">{{ ucfirst($peticion->estado) }}</span>
                            @endif
                            @if ($peticion->categoria)
                                <span class="badge badge-categoria">{{ $peticion->categoria->nombre }}</span>
                            @endif
                        </div>

                        <h4 class="card-title fw-bold">{{ $peticion->titulo }}</h4>
                        <p class="texto-suave mb-2">{{ $peticion->descripcion }}</p>
                        <p class="mb-3"><span class="texto-suave">Destinatario:</span> {{ $peticion->destinatario }}</p>

                        <div class="progress mb-1" role="progressbar">
                            <div class="progress-bar" style="width: {{ $porcentaje }}%"></div>
                        </div>
                        <p class="small texto-suave">{{ number_format($peticion->firmantes, 0, ',', '.') }} firmas</p>

                        <div class="d-flex flex-wrap gap-2">
                            <a href="{{ route('admin.peticiones.show', $peticion->id) }}" class="btn btn-amarillo">Ver detalle</a>
                            <a href="{{ route('admin.peticiones.edit', $peticion->id) }}" class="btn btn-borde">Editar</a>
                            <form method="post" action="{{ route('admin.peticiones.estado', $peticion->id) }}">
                                @csrf
                                @method('PUT')
                                <button type="submit" class="btn btn-outline-success fw-bold">
                                    {{ $peticion->estado === 'aceptada' ? 'Marcar pendiente' : 'Aceptar' }}
                                </button>
                            </form>
                            <form method="post" action="{{ route('admin.peticiones.delete', $peticion->id) }}"
                                  onsubmit="return confirm('¿Seguro que quieres borrar esta petición?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-outline-danger fw-bold">Borrar</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endforeach

    {!! $peticiones->links() !!}
@endsection
