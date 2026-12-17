@extends('layouts.public')

@section('title', 'change.org - Página no encontrada')

@section('content')
    <section class="portada">
        <div class="container text-center">
            <h1><span class="texto-rojo">404</span></h1>
            <h2 class="mb-3">Página no encontrada</h2>
            <p class="text-secondary">La página que buscas no existe o se ha movido.</p>
            <a href="{{ route('home') }}" class="btn btn-rojo me-2">Volver al inicio</a>
            <a href="{{ route('peticiones.index') }}" class="btn btn-outline-dark rounded-pill">Ver peticiones</a>
        </div>
    </section>
@endsection
