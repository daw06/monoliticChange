@extends('layouts.admin')
@section('content')
    <div class="container">
        <h2 class="py-5 text-center">{{ isset($categoria) ? 'Editar categoría' : 'Nueva categoría' }}</h2>

        @include('peticiones._alertas')

        <form method="POST"
              action="{{ isset($categoria) ? route('admin.categorias.update', $categoria->id) : route('admin.categorias.store') }}">
            @csrf
            @isset($categoria)
                @method('PUT')
            @endisset

            <div class="mb-3">
                <label for="nombre" class="form-label">Nombre</label>
                <input id="nombre" type="text" name="nombre" maxlength="255"
                       value="{{ old('nombre', $categoria->nombre ?? '') }}"
                       class="form-control @error('nombre') is-invalid @enderror" required>
                @error('nombre')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <a href="{{ route('admin.categorias.index') }}" class="btn btn-secondary">Volver</a>
            <button type="submit" class="btn btn-success">Guardar</button>
        </form>
    </div>
@endsection
