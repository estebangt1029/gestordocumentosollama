@extends('layouts.app')

@section('title', 'Bienvenido')

@section('content')
<div class="container py-5">
    <div class="p-5 mb-4 bg-light rounded-3">
        <div class="container-fluid py-5">
            <h1 class="display-5 fw-bold">Bienvenido a {{ config('app.name', 'Laravel') }}</h1>
            <p class="col-md-8 fs-4">Tu gestor de documentos inteligente.</p>
            @if (Route::has('login'))
                <div class="d-flex gap-2">
                    @auth
                        <a href="{{ url('/dashboard') }}" class="btn btn-primary btn-lg">Dashboard</a>
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg">Iniciar Sesión</a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn btn-outline-primary btn-lg">Registrarse</a>
                        @endif
                    @endauth
                </div>
            @endif
        </div>
    </div>

    <div class="row align-items-md-stretch">
        <div class="col-md-6">
            <div class="h-100 p-5 bg-light border rounded-3">
                <h2>Documentación</h2>
                <p>Explora la documentación oficial de Laravel para aprender más sobre el framework.</p>
                <a href="https://laravel.com/docs" target="_blank" class="btn btn-outline-secondary">Ver Documentación</a>
            </div>
        </div>
        <div class="col-md-6">
            <div class="h-100 p-5 bg-light border rounded-3">
                <h2>Laracasts</h2>
                <p>Mira tutoriales en video en Laracasts para mejorar tus habilidades en Laravel.</p>
                <a href="https://laracasts.com" target="_blank" class="btn btn-outline-secondary">Ver Laracasts</a>
            </div>
        </div>
    </div>
</div>
@endsection