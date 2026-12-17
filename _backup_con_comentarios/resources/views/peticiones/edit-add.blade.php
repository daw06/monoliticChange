@extends('layouts.public')

@php
    $editando = isset($peticion);
@endphp

@section('title', 'change.org - ' . ($editando ? 'Editar petición' : 'Inicia una petición'))

@section('content')
    <main class="container-xl py-4 mb-5 pb-5">
        <form method="POST" enctype="multipart/form-data" class="formulario-crear"
              action="{{ $editando ? route('peticiones.update', $peticion->id) : route('peticiones.store') }}">
            @csrf
            @if ($editando)
                @method('PUT')
            @endif

            <!-- Título -->
            <div class="zona-titulo py-5">
                <div class="col-lg-8 mx-auto px-3">
                    @include('peticiones._alertas')
                    <div class="raya-roja raya-fina mb-4"></div>
                    <label for="titulo" class="form-label">Título</label>
                    <input id="titulo" type="text" name="titulo" maxlength="255" placeholder="Tu título único"
                           value="{{ old('titulo', $peticion->titulo ?? '') }}"
                           class="form-control input-titulo @error('titulo') is-invalid @enderror" required>
                    @error('titulo')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="col-lg-8 mx-auto px-3 py-4">

                <!-- Imagen -->
                <div class="d-flex flex-wrap align-items-center gap-2 mb-1">
                    <button type="button" class="btn btn-gris" disabled><i class="bi bi-image me-2"></i>Crear imagen</button>
                    <label for="files" class="btn btn-gris mb-0"><i class="bi bi-upload me-2"></i>Usar mis fotos</label>
                    <input id="files" type="file" name="files[]" accept="image/*" multiple
                           class="visually-hidden @error('files') is-invalid @enderror @error('files.*') is-invalid @enderror">
                    <span id="nombre-archivo" class="small texto-suave"></span>
                </div>
                <div class="form-text mb-2">Opcional. Puedes elegir varias imágenes (hasta 10, de 5 MB como máximo cada una).{{ $editando ? ' Déjalo vacío para mantener las actuales; si eliges nuevas, sustituyen a las anteriores.' : '' }}</div>
                @error('files')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
                @foreach ($errors->get('files.*') as $mensajes)
                    <div class="invalid-feedback d-block">{{ $mensajes[0] }}</div>
                @endforeach

                <!-- Destinatario y categoría -->
                <div class="row g-3 mt-3">
                    <div class="col-md-6">
                        <label for="destinatario" class="form-label fw-bold">¿A quién va dirigida?</label>
                        <input id="destinatario" type="text" name="destinatario"
                               value="{{ old('destinatario', $peticion->destinatario ?? '') }}"
                               class="form-control campo-oscuro @error('destinatario') is-invalid @enderror" required>
                        @error('destinatario')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="col-md-6">
                        <label for="categoria" class="form-label fw-bold">Categoría</label>
                        <select id="categoria" name="categoria"
                                class="form-select campo-oscuro @error('categoria') is-invalid @enderror" required>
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
                </div>

                <!-- La causa -->
                <h2 class="fw-bold mt-5 mb-3"><label for="descripcion">La causa</label></h2>
                <div class="editor @error('descripcion') editor-error @enderror">
                    <div class="barra d-flex flex-wrap align-items-center" aria-hidden="true">
                        <button type="button" tabindex="-1"><i class="bi bi-type-bold"></i></button>
                        <button type="button" tabindex="-1"><i class="bi bi-type-italic"></i></button>
                        <span class="separador"></span>
                        <button type="button" tabindex="-1"><i class="bi bi-list-ol"></i></button>
                        <button type="button" tabindex="-1"><i class="bi bi-list-ul"></i></button>
                        <span class="separador"></span>
                        <button type="button" tabindex="-1"><i class="bi bi-link-45deg"></i></button>
                        <span class="separador"></span>
                        <button type="button" tabindex="-1"><i class="bi bi-play-btn"></i></button>
                        <span class="separador"></span>
                        <button type="button" tabindex="-1"><i class="bi bi-image"></i></button>
                        <span class="separador"></span>
                        <button type="button" tabindex="-1"><i class="bi bi-question-circle"></i></button>
                    </div>
                    <textarea id="descripcion" name="descripcion" rows="10"
                              class="form-control @error('descripcion') is-invalid @enderror" required>{{ old('descripcion', $peticion->descripcion ?? '') }}</textarea>
                </div>
                @error('descripcion')
                    <div class="invalid-feedback d-block">{{ $message }}</div>
                @enderror
            </div>

            <!-- Barra fija inferior -->
            <div class="barra-inferior fixed-bottom py-3">
                <div class="container-xl d-flex justify-content-end gap-3">
                    <a href="{{ $editando ? route('peticiones.mine') : route('peticiones.index') }}" class="btn btn-borde fs-5 px-4">Volver</a>
                    <button type="submit" class="btn btn-amarillo fs-5 px-4">{{ $editando ? 'Guardar cambios' : 'Continuar' }}</button>
                </div>
            </div>
        </form>
    </main>
@endsection

@push('scripts')
<script>
    // Muestra los nombres de las fotos elegidas junto al botón "Usar mis fotos"
    document.getElementById('files').addEventListener('change', function () {
        const nombres = Array.from(this.files).map(f => f.name);
        document.getElementById('nombre-archivo').textContent =
            nombres.length > 1 ? nombres.length + ' imágenes: ' + nombres.join(', ') : (nombres[0] || '');
    });
</script>
@endpush
