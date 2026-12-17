@extends('layouts.public')

@section('title', 'change.org - Peticiones')

@section('content')
    <section class="portada">
        <div class="container">
            <h1>{{ request('estado') === 'aceptada' ? 'Victorias' : 'Descubre peticiones' }}</h1>
            <p class="text-secondary">Encuentra causas que te importan y apóyalas con tu firma.</p>
            <form action="{{ route('peticiones.index') }}" method="GET" class="d-flex gap-2">
                @if (request('categoria'))
                    <input type="hidden" name="categoria" value="{{ request('categoria') }}">
                @endif
                <input type="search" name="q" value="{{ request('q') }}" class="form-control" placeholder="Buscar peticiones">
                <button type="submit" class="btn btn-rojo">Buscar</button>
            </form>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            @include('peticiones._alertas')

            <div class="mb-4">
                <a href="{{ route('peticiones.index', request()->except('categoria', 'page')) }}"
                   class="btn {{ request('categoria') ? 'btn-outline-dark' : 'btn-dark' }} btn-sm rounded-pill mb-2">Todas</a>
                @foreach ($categorias as $categoria)
                    <a href="{{ route('peticiones.index', array_merge(request()->except('page'), ['categoria' => $categoria->id])) }}"
                       class="btn {{ request('categoria') == $categoria->id ? 'btn-dark' : 'btn-outline-dark' }} btn-sm rounded-pill mb-2">{{ $categoria->nombre }}</a>
                @endforeach
            </div>

            <div class="row">
                @forelse ($peticiones as $peticion)
                    @include('peticiones._card')
                @empty
                    <p class="text-secondary">No hay peticiones que coincidan.</p>
                @endforelse
            </div>

            <nav>
                {{ $peticiones->links() }}
            </nav>
        </div>
    </section>
@endsection
