@extends('layouts.public')

@section('title', 'change.org - Algo ha ido mal')

@section('content')
    <section class="portada">
        <div class="container text-center">
            <h1><span class="texto-rojo">500</span></h1>
            <h2 class="mb-3">Algo ha ido mal</h2>
            <p class="text-secondary">Ha ocurrido un error en el servidor. Inténtalo de nuevo más tarde.</p>
            <a href="{{ route('home') }}" class="btn btn-rojo me-2">Volver al inicio</a>
            <a href="{{ route('peticiones.index') }}" class="btn btn-outline-dark rounded-pill">Ver peticiones</a>
        </div>
    </section>
@endsection
