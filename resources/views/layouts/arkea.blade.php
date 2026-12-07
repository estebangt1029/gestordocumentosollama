<!doctype html>
<html lang="es" data-theme="dark">
<head>
  <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
  <title>@yield('title', 'Documentos') · Gestor IA</title>
  <script>document.documentElement.dataset.theme = localStorage.getItem('tema') || 'dark'</script>
  <link rel="stylesheet" href="{{ asset('css/arkea.css') }}">
</head>
<body>
@php $u = auth()->user() ?? \App\Models\Usuario::with(['persona', 'rol'])->first(); @endphp
<div class="app">
  <aside class="side">
    <div class="brand"><div class="logo">G</div><div><b>GESTOR <span>IA</span></b><small>VERSIÓN 1.0.0</small></div></div>
    <div class="sesion">
      <div class="on">SESIÓN ACTIVA</div>
      <strong>{{ $u?->persona?->nombre_completo ?? 'Invitado' }}</strong>
      <small>Usuario: {{ $u?->username }}</small><small>Rol: {{ $u?->rol?->nombre_rol }}</small>
    </div>
    <nav class="nav">
      <a href="#"><i>▦</i> Panel Principal</a>
      <a href="{{ route('documentos.index') }}" class="{{ request()->routeIs('documentos.*') ? 'on' : '' }}"><i>📄</i> Documentos</a>
      <a href="#"><i>✨</i> Análisis IA</a>
      @if (auth()->user()?->tienePermiso('usuarios.gestionar'))
      <a href="{{ route('usuarios.index') }}" class="{{ request()->routeIs('usuarios.*') ? 'on' : '' }}"><i>👥</i> Usuarios</a>
      @endif
      <a href="#"><i>🛡</i> Roles y permisos</a>
      <a href="#"><i>🕘</i> Auditoría</a>
    </nav>
  </aside>
  <div>
    <div class="top">
      <span class="t">@yield('title', 'Documentos')</span>
      <button class="btn" onclick="const t=document.documentElement.dataset.theme==='dark'?'light':'dark';document.documentElement.dataset.theme=t;localStorage.setItem('tema',t)">◐ Tema</button>
      @if (Route::has('logout'))
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn">Cerrar sesión</button></form>
      @endif
    </div>
    <main class="main">
      @if (session('ok'))<div class="flash">{{ session('ok') }}</div>@endif
      @yield('content')
    </main>
  </div>
</div>
</body>
</html>
