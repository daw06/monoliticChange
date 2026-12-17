@extends('layouts.public')

@section('title', 'change.org - Peticiones firmadas')

@section('content')
    <section class="portada">
        <div class="container">
            <h1>Peticiones firmadas</h1>
            <p class="text-secondary">Las causas que has apoyado con tu firma.</p>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            @include('peticiones._alertas')

            <div class="row">
                @forelse ($peticiones as $peticion)
                    @include('peticiones._card')
                @empty
                    <p class="text-secondary">Todavía no has firmado ninguna petición.</p>
                @endforelse
            </div>

            <nav>
                {{ $peticiones->links() }}
            </nav>
        </div>
    </section>
@endsection
