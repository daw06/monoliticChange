@extends('layouts.public')

@section('title', 'change.org - ' . $peticion->titulo)

@section('content')
    @php
        $imagen = $peticion->imagenUrl(1200, 600);
        $objetivo = \App\Models\Peticione::OBJETIVO_FIRMAS;
        $porcentaje = min(100, round($peticion->firmantes * 100 / $objetivo));
    @endphp
    <section class="py-5">
        <div class="container">
            @include('peticiones._alertas')
            <div class="row">

                <div class="col-12 col-lg-8 mb-4">
                    @if ($peticion->estado === 'aceptada')
                        <span class="badge bg-success mb-2">Victoria</span>
                    @endif
                    @if ($peticion->categoria)
                        <span class="badge bg-secondary mb-2">{{ $peticion->categoria->nombre }}</span>
                    @endif
                    <h1 class="fw-bold">{{ $peticion->titulo }}</h1>
                    <p class="text-secondary">
                        Creada por <strong>{{ $peticion->user->name ?? 'Anónimo' }}</strong>
                        · Dirigida a {{ $peticion->destinatario }}
                    </p>

                    @if ($imagen)
                        <img src="{{ $imagen }}" class="imagen-peticion mb-4" alt="{{ $peticion->titulo }}">
                    @else
                        <div class="sin-imagen grande mb-4"><i class="bi bi-megaphone"></i></div>
                    @endif

                    <h3>El problema</h3>
                    <p>{!! nl2br(e($peticion->descripcion)) !!}</p>
                    <p><strong>Comparte esta petición.</strong> Cuantas más firmas, más fácil será que nos escuchen.</p>
                </div>

                <div class="col-12 col-lg-4">
                    <div class="card shadow-sm">
                        <div class="card-body">
                            <h2 class="fw-bold mb-0">{{ number_format($peticion->firmantes, 0, ',', '.') }}</h2>
                            <p class="text-secondary">firmas de {{ number_format($objetivo, 0, ',', '.') }}</p>
                            <div class="progress mb-4">
                                <div class="progress-bar" style="width: {{ $porcentaje }}%"></div>
                            </div>
                            <p class="small text-secondary mb-1"><i class="bi bi-calendar3"></i> Publicada el {{ $peticion->created_at?->format('d/m/Y') }}</p>
                            <p class="small text-secondary"><i class="bi bi-flag"></i> Estado: {{ ucfirst($peticion->estado) }}</p>
                            @auth
                                @if ($firmada)
                                    <button type="button" class="btn btn-success w-100 rounded-pill mb-2" disabled><i class="bi bi-check-circle"></i> Ya has firmado</button>
                                @else
                                    <form method="POST" action="{{ route('peticiones.firmar', $peticion->id) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-rojo w-100 mb-2">Firmar esta petición</button>
                                    </form>
                                @endif
                                @if ($peticion->user_id === Auth::id())
                                    <a href="{{ route('peticiones.edit', $peticion->id) }}" class="btn btn-outline-dark w-100 rounded-pill mb-2">Editar</a>
                                @endif
                            @else
                                <a href="{{ route('login') }}" class="btn btn-rojo w-100 mb-2">Inicia sesión para firmar</a>
                            @endauth
                            <a href="{{ route('peticiones.index') }}" class="btn btn-outline-dark w-100 rounded-pill">Volver a peticiones</a>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection
