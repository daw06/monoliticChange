@extends('layouts.public')

@section('title', 'change.org - Mis peticiones')

@section('content')
    <section class="portada">
        <div class="container">
            <h1>Mis peticiones</h1>
            <p class="text-secondary">Las peticiones que has creado. Desde aquí puedes editarlas o borrarlas.</p>
            <a href="{{ route('peticiones.create') }}" class="btn btn-rojo">Inicia una petición</a>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            @include('peticiones._alertas')

            <div class="row">
                @forelse ($peticiones as $peticion)
                    @include('peticiones._card', ['acciones' => true])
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
