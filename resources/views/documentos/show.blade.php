@extends('layouts.app')
@section('title', $documento->nombre)
@section('content')
@php
  $puede = auth()->user()->tienePermiso('analisis.ejecutar');
  $enCurso = $analisis->flatten()->contains(fn($a) => in_array($a->estado->nombre_estado, ['Pendiente', 'Procesando']));
@endphp

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">{{ $documento->nombre }}</h1>
  <a href="{{ route('documentos.index') }}" class="btn btn-outline-secondary">Volver</a>
</div>

<dl class="row mb-4">
  <dt class="col-sm-2">Estado</dt><dd class="col-sm-4">{{ $documento->estado->nombre_estado }}</dd>
  <dt class="col-sm-2">Archivo</dt><dd class="col-sm-4">{{ strtoupper($version?->extension) }} ({{ $version?->peso_legible }})</dd>
  <dt class="col-sm-2">Versión</dt><dd class="col-sm-4">{{ $version?->numero }} de {{ $documento->versiones->count() }}</dd>
  <dt class="col-sm-2">Subido por</dt><dd class="col-sm-4">{{ $documento->usuario?->persona?->nombre_completo }}</dd>
</dl>

<ul class="nav nav-tabs" role="tablist">
  @foreach ($tipos as $i => $t)
    <li class="nav-item"><button class="nav-link {{ $i === 0 ? 'active' : '' }}" data-bs-toggle="tab" data-bs-target="#t{{ $t->id }}" type="button">{{ $t->nombre }}</button></li>
  @endforeach
</ul>

<div class="tab-content border border-top-0 p-3 mb-4">
  @foreach ($tipos as $i => $t)
    @php $a = $analisis[$t->id][0] ?? null; $estado = $a?->estado->nombre_estado; @endphp
    <div class="tab-pane fade {{ $i === 0 ? 'show active' : '' }}" id="t{{ $t->id }}">

      @if (in_array($estado, ['Pendiente', 'Procesando']))
        <div class="alert alert-info d-flex align-items-center gap-2 mb-0">
          <div class="spinner-border spinner-border-sm"></div>
          {{ $estado === 'Pendiente' ? 'En cola, esperando al worker...' : 'La IA está analizando el documento...' }}
        </div>

      @elseif ($estado === 'Error')
        <div class="alert alert-danger">{{ $a->error }}</div>

      @elseif ($estado === 'Completado')
        <p class="text-muted small">Modelo {{ $a->modelo }} · versión {{ $a->version_analisis }}
          @if ($a->duracion_ms) · {{ round($a->duracion_ms / 1000, 1) }} s @endif</p>
        @include('documentos._resultado', ['data' => $a->resultado ?? []])

      @else
        <p class="text-muted">Todavía no hay un análisis de este tipo.</p>
      @endif

      @if ($puede && !in_array($estado, ['Pendiente', 'Procesando']))
        <form method="POST" action="{{ route('documentos.analizar', $documento) }}" class="mt-3">
          @csrf <input type="hidden" name="tipo_id" value="{{ $t->id }}">
          <button class="btn btn-primary">{{ $a ? 'Analizar de nuevo' : 'Analizar con IA' }}</button>
        </form>
      @endif
    </div>
  @endforeach
</div>

<script>
  // recordar la pestaña activa entre recargas
  const key = 'tab-doc-{{ $documento->id }}';
  const saved = sessionStorage.getItem(key);
  if (saved) bootstrap.Tab.getOrCreateInstance(document.querySelector('[data-bs-target="' + saved + '"]'))?.show();
  document.querySelectorAll('[data-bs-toggle=tab]').forEach(b =>
    b.addEventListener('shown.bs.tab', e => sessionStorage.setItem(key, e.target.dataset.bsTarget)));
  @if ($enCurso) setTimeout(() => location.reload(), 5000); @endif
</script>
@endsection
