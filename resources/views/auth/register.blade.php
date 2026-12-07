@extends('layouts.app')

@section('title', 'Registrarse')

@section('content')
<div class="d-flex justify-content-center align-items-center min-vh-100 bg-light">
    <div class="card shadow-lg" style="width: 100%; max-width: 440px;">
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <h3 class="card-title">Registrarse</h3>
                <p class="text-muted">Crea tu cuenta</p>
            </div>

            <form method="POST" action="{{ route('register') }}">
                @csrf

                <div class="mb-3">
                    <label for="name" class="form-label">Nombre</label>
                    <input id="name" class="form-control @error('name') is-invalid @enderror" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" />
                    @error('name')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">Email</label>
                    <input id="email" class="form-control @error('email') is-invalid @enderror" type="email" name="email" value="{{ old('email') }}" required autocomplete="username" />
                    @error('email')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Contraseña</label>
                    <input id="password" class="form-control @error('password') is-invalid @enderror"
                            type="password"
                            name="password"
                            required autocomplete="new-password" />
                    @error('password')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">Confirmar Contraseña</label>
                    <input id="password_confirmation" class="form-control @error('password_confirmation') is-invalid @enderror"
                            type="password"
                            name="password_confirmation" required autocomplete="new-password" />
                    @error('password_confirmation')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                <div class="d-grid gap-2 mt-4">
                    <button type="submit" class="btn btn-primary">Registrarse</button>
                </div>

                <div class="text-center mt-3">
                    <a class="text-decoration-none" href="{{ route('login') }}">
                        ¿Ya estás registrado?
                    </a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
