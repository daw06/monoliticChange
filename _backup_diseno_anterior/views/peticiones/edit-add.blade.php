@extends('layouts.public')

@php
    $editando = isset($peticion);
@endphp

@section('title', 'change.org - ' . ($editando ? 'Editar petición' : 'Inicia una petición'))

@section('content')
    <section class="portada">
        <div class="container">
            <div class="row justify-content-center my-4">
                <div class="col-12 col-lg-8">
                    <div class="card shadow-sm">
                        <div class="card-body p-4">
                            <h2 class="mb-4 text-center">{{ $editando ? 'Editar petición' : 'Inicia una petición' }}</h2>

                            @include('peticiones._alertas')

                            <form method="POST" enctype="multipart/form-data"
                                  action="{{ $editando ? route('peticiones.update', $peticion->id) : route('peticiones.store') }}">
                                @csrf
                                @if ($editando)
                                    @method('PUT')
                                @endif

                                <div class="mb-3">
                                    <label for="titulo" class="form-label">Título</label>
                                    <input id="titulo" type="text" name="titulo" maxlength="255"
                                           value="{{ old('titulo', $peticion->titulo ?? '') }}"
                                           class="form-control @error('titulo') is-invalid @enderror" required>
                                    @error('titulo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="destinatario" class="form-label">¿A quién va dirigida?</label>
                                    <input id="destinatario" type="text" name="destinatario"
                                           value="{{ old('destinatario', $peticion->destinatario ?? '') }}"
                                           class="form-control @error('destinatario') is-invalid @enderror" required>
                                    @error('destinatario')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="categoria" class="form-label">Categoría</label>
                                    <select id="categoria" name="categoria"
                                            class="form-select @error('categoria') is-invalid @enderror" required>
                                        <option value="">Elige una categoría</option>
                                        @foreach ($categorias as $categoria)
                                            <option value="{{ $categoria->id }}"
                                                @selected(old('categoria', $peticion->categoria_id ?? '') == $categoria->id)>{{ $categoria->nombre }}</option>
                                        @endforeach
                                    </select>
                                    @error('categoria')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-3">
                                    <label for="descripcion" class="form-label">Explica el problema</label>
                                    <textarea id="descripcion" name="descripcion" rows="6"
                                              class="form-control @error('descripcion') is-invalid @enderror" required>{{ old('descripcion', $peticion->descripcion ?? '') }}</textarea>
                                    @error('descripcion')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="mb-4">
                                    <label for="file" class="form-label">Foto que represente la petición</label>
                                    <input id="file" type="file" name="file" accept="image/*"
                                           class="form-control @error('file') is-invalid @enderror" {{ $editando ? '' : 'required' }}>
                                    <div class="form-text">Imagen de 5 MB como máximo.{{ $editando ? ' Déjalo vacío para mantener la actual.' : '' }}</div>
                                    @error('file')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <button type="submit" class="btn btn-rojo w-100">{{ $editando ? 'Guardar cambios' : 'Crear petición' }}</button>
                            </form>

                            <p class="text-center mt-3 mb-0">
                                <a href="{{ $editando ? route('peticiones.mine') : route('peticiones.index') }}" class="texto-rojo">Cancelar</a>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
