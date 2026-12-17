@extends('layouts.admin')
@section('content')
    <div class="container">
        <h2 class="py-5 text-center">{{ isset($user) ? 'Editar usuario' : 'Nuevo usuario' }}</h2>

        @include('peticiones._alertas')

        <form method="POST"
              action="{{ isset($user) ? route('admin.users.update', $user->id) : route('admin.users.store') }}">
            @csrf
            @isset($user)
                @method('PUT')
            @endisset

            <div class="mb-3">
                <label for="name" class="form-label">Nombre</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name ?? '') }}"
                       class="form-control @error('name') is-invalid @enderror" required>
                @error('name')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email', $user->email ?? '') }}"
                       class="form-control @error('email') is-invalid @enderror" required>
                @error('email')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="password" class="form-label">Contraseña {{ isset($user) ? '(déjala vacía para no cambiarla)' : '' }}</label>
                <input id="password" type="password" name="password"
                       class="form-control @error('password') is-invalid @enderror" {{ isset($user) ? '' : 'required' }}>
                @error('password')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="mb-3">
                <label for="role" class="form-label">Rol</label>
                <select id="role" name="role" class="form-select">
                    <option value="1" @selected(old('role', $user->role ?? 1) == 1)>Usuario</option>
                    <option value="2" @selected(old('role', $user->role ?? 1) == 2)>Administrador</option>
                </select>
            </div>

            <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">Volver</a>
            <button type="submit" class="btn btn-success">Guardar</button>
        </form>
    </div>
@endsection
