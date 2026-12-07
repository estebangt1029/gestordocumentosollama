<!doctype html>
<html lang="es">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title') - Gestor de documentos</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
<nav class="navbar navbar-expand-lg bg-body-tertiary border-bottom mb-4">
  <div class="container">
    <a class="navbar-brand" href="{{ Route::has('panel') ? route('panel') : route('documentos.index') }}">Gestor de documentos</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav me-auto">
  @php
    $items = [
      ['panel', 'Panel', null],
      ['documentos.index', 'Documentos', 'documentos.ver'],
      ['analisis.index', 'Análisis', 'documentos.ver'],
      ['personas.index', 'Personas', 'usuarios.gestionar'],
      ['usuarios.index', 'Usuarios', 'usuarios.gestionar'],
      ['roles.index', 'Roles', 'usuarios.gestionar'],
      ['auditoria.index', 'Auditoría', 'auditoria.ver'],
    ];
  @endphp
  @foreach ($items as [$ruta, $texto, $permiso])
    @if (Route::has($ruta) && (!$permiso || auth()->user()?->tienePermiso($permiso)))
      <li class="nav-item">
        <a class="nav-link {{ request()->routeIs(strtok($ruta, '.') . '.*') || request()->routeIs($ruta) ? 'active' : '' }}"
           href="{{ route($ruta) }}">{{ $texto }}</a>
      </li>
    @endif
  @endforeach
</ul>
      <span class="navbar-text me-3">{{ auth()->user()?->username }}</span>
      <form method="POST" action="{{ route('logout') }}">
        @csrf
        <button class="btn btn-sm btn-outline-secondary">Cerrar sesión</button>
      </form>
    </div>
  </div>
</nav>

<main class="container pb-5">
  @if (session('ok'))
    <div class="alert alert-success">{{ session('ok') }}</div>
  @endif
  @yield('content')
</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>