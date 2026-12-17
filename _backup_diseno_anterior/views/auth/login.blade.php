@extends('layouts.public')

@section('title', 'change.org - Login')

@section('content')
    <section class="portada"><div class="container">
        <div class="row justify-content-center my-5">
            <div class="col-md-6 col-lg-5">
                <div class="card shadow-sm">
                    <div class="card-body p-4">
                        <h2 class="mb-4 text-center">Iniciar sesión</h2>

                        <form method="POST" action="{{ route('login') }}">
                            @csrf

                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input id="email" type="email" name="email" value="{{ old('email') }}"
                                       class="form-control @error('email') is-invalid @enderror"
                                       required autofocus autocomplete="username">
                                @error('email')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="password" class="form-label">Contraseña</label>
                                <input id="password" type="password" name="password"
                                       class="form-control @error('password') is-invalid @enderror"
                                       required autocomplete="current-password">
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3 form-check">
                                <input id="remember_me" type="checkbox" name="remember" class="form-check-input">
                                <label for="remember_me" class="form-check-label">Recordarme</label>
                            </div>

                            <button type="submit" class="btn btn-rojo w-100">Entrar</button>
                        </form>

                        <p class="text-center mt-3 mb-0">
                            ¿No tienes cuenta? <a href="{{ route('register') }}" class="texto-rojo">Regístrate</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
    </section>
@endsection
