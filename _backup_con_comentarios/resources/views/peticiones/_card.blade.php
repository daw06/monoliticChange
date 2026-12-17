@php
    $imagen = $peticion->imagenUrl(600, 400);
    $porcentaje = min(100, round($peticion->firmantes * 100 / \App\Models\Peticione::OBJETIVO_FIRMAS));
@endphp
<div class="col-12 col-md-6 col-lg-4 mb-4">
    <div class="card tarjeta-peticion h-100">
        @if ($imagen)
            <img src="{{ $imagen }}" class="card-img-top" alt="{{ $peticion->titulo }}" loading="lazy">
        @else
            <div class="sin-imagen"><i class="bi bi-megaphone"></i></div>
        @endif
        <div class="card-body d-flex flex-column">
            <div class="mb-2">
                @if ($peticion->estado === 'aceptada')
                    <span class="badge bg-success">Victoria</span>
                @elseif (!empty($acciones))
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
            <a href="{{ route('peticiones.show', $peticion->id) }}" class="btn btn-amarillo w-100 mt-auto">Ver petición</a>
            @if (!empty($acciones))
                <div class="d-flex gap-2 mt-2">
                    <a href="{{ route('peticiones.edit', $peticion->id) }}" class="btn btn-borde w-50">Editar</a>
                    <form method="POST" action="{{ route('peticiones.delete', $peticion->id) }}" class="w-50"
                          onsubmit="return confirm('¿Seguro que quieres borrar esta petición?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-outline-danger w-100 fw-bold">Borrar</button>
                    </form>
                </div>
            @endif
        </div>
    </div>
</div>
