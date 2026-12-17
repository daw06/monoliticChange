@extends('layouts.public')

@section('title', 'change.org - Inicio')

@section('content')
    <section class="portada">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-12 col-lg-6 mb-4 mb-lg-0">
                    <h1>El cambio empieza <span class="texto-rojo">contigo</span></h1>
                    <p class="text-secondary">Crea una petición, consigue firmas y haz que llegue a quien puede cambiar las cosas.</p>
                    <form action="{{ route('peticiones.index') }}" method="GET" class="d-flex gap-2">
                        <input type="text" name="q" class="form-control" placeholder="¿Qué quieres cambiar?">
                        <button type="submit" class="btn btn-rojo">Buscar</button>
                    </form>
                </div>
                <div class="col-12 col-lg-6">
                    <img src="https://images.unsplash.com/photo-1625566215500-7169a58f9594?auto=format&fit=crop&w=800&h=500&q=70" class="img-fluid rounded-4" alt="Personas apoyando una causa">
                </div>
            </div>
        </div>
    </section>

    <section class="py-5">
        <div class="container text-center">
            <h2 class="mb-4">¿Cómo funciona?</h2>
            <div class="row">
                <div class="col-12 col-md-4 mb-4">
                    <span class="numero">1</span>
                    <h5 class="mt-3">Crea tu petición</h5>
                    <p class="text-secondary">En solo dos minutos.</p>
                </div>
                <div class="col-12 col-md-4 mb-4">
                    <span class="numero">2</span>
                    <h5 class="mt-3">Consigue firmas</h5>
                    <p class="text-secondary">Compártela con tu gente.</p>
                </div>
                <div class="col-12 col-md-4 mb-4">
                    <span class="numero">3</span>
                    <h5 class="mt-3">Logra el cambio</h5>
                    <p class="text-secondary">Llega a quien decide.</p>
                </div>
            </div>
        </div>
    </section>

    <section class="pb-5">
        <div class="container">
            @include('peticiones._alertas')
            <h2 class="mb-4">Peticiones destacadas</h2>
            <div class="row">
                @forelse ($destacadas as $peticion)
                    @include('peticiones._card')
                @empty
                    <p class="text-secondary">Todavía no hay peticiones.</p>
                @endforelse
            </div>
            <div class="text-center">
                <a href="{{ route('peticiones.index') }}" class="btn btn-outline-dark">Ver todas las peticiones</a>
            </div>
        </div>
    </section>
@endsection
