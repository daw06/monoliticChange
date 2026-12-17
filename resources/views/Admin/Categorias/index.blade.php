@extends('layouts.admin')
@section('content')
    <style>
        .imagen {
            width: 100%;
            height: 100%;
        }
    </style>
    <div class="container">
        <h2 class="py-5 text-center">Categorías Creadas</h2>

        @include('peticiones._alertas')

        <div class="">
            {{-- Agregar categoría --}}
            <div class="mb-3">
                <a href="{{ route('admin.categorias.create') }}" class="btn btn-success">Agregar Categoría</a>
            </div>

            @foreach($categorias as $categoria)
                <div class="card flex-row m-auto mb-2">
                    <div class="card-body my-auto mx-4">
                        <p class="card-text">{{ $categoria->nombre }}</p>
                    </div>

                    {{-- Botones de Editar y Eliminar --}}
                    <div class="card-body my-auto ml-auto">
                        <a href="{{ route('admin.categorias.edit', $categoria->id) }}" class="btn btn-primary mr-2">Editar</a>
                        <form action="{{ route('admin.categorias.delete', $categoria->id) }}" method="post" style="display: inline-block;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">Eliminar</button>
                        </form>
                    </div>
                </div>
            @endforeach

            {!! $categorias->links() !!}
        </div>
    </div>
@endsection
