@extends('layouts.public')

@section('title', 'change.org - No tienes permiso')

@section('content')
    <section class="portada">
        <div class="container text-center">
            <h1><span class="texto-rojo">403</span></h1>
            <h2 class="mb-3">No tienes permiso</h2>
            <p class="text-secondary">No puedes acceder a esta página.</p>
            <a href="{{ route('home') }}" class="btn btn-rojo me-2">Volver al inicio</a>
            <a href="{{ route('peticiones.index') }}" class="btn btn-outline-dark rounded-pill">Ver peticiones</a>
        </div>
    </section>
@endsection
