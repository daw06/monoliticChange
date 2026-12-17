@extends('layouts.public')

@section('title', 'change.org - La página ha caducado')

@section('content')
    <section class="portada">
        <div class="container text-center">
            <h1><span class="texto-rojo">419</span></h1>
            <h2 class="mb-3">La página ha caducado</h2>
            <p class="text-secondary">Tu sesión ha caducado. Recarga la página e inténtalo de nuevo.</p>
            <a href="{{ route('home') }}" class="btn btn-rojo me-2">Volver al inicio</a>
            <a href="{{ route('peticiones.index') }}" class="btn btn-outline-dark rounded-pill">Ver peticiones</a>
        </div>
    </section>
@endsection
