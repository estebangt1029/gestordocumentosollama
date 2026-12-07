@extends('layouts.app')
@section('title', 'Documentos')
@section('content')

<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Documentos</h1>
  <a href="{{ route('documentos.create') }}" class="btn btn-primary">Subir documento</a>
</div>

<form method="GET" class="row g-2 mb-3">
  <div class="col-md-5">
    <input type="text" name="q" class="form-control" placeholder="Buscar por nombre" value="{{ request('q') }}">
  </div>
  <div class="col-md-3">
    <select name="estado_id" class="form-select">
      <option value="">Todos los estados</option>
      @foreach ($estados as $e)
        <option value="{{ $e->id }}" @selected(request('estado_id') == $e->id)>{{ $e->nombre_estado }}</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-2">
    <select name="por_pagina" class="form-select">
      @foreach ([10, 25, 50] as $n)
        <option value="{{ $n }}" @selected($porPagina == $n)>{{ $n }} por página</option>
      @endforeach
    </select>
  </div>
  <div class="col-md-2 d-flex gap-2">
    <button class="btn btn-secondary">Buscar</button>
    <a href="{{ route('documentos.index') }}" class="btn btn-outline-secondary">Limpiar</a>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead class="table-light">
      <tr>
        <th>Nombre</th>
        <th>Archivo</th>
        <th>Estado</th>
        <th>Versión</th>
        <th>Fecha</th>
        <th class="text-end">Acciones</th>
      </tr>
    </thead>
    <tbody>
    @forelse ($docs as $d)
      @php
        $color = match ($d->estado->nombre_estado) {
            'Analizado' => 'success',
            'Archivado' => 'dark',
            default => 'secondary',
        };
      @endphp
      <tr>
        <td>
          {{ $d->nombre }}
          <div class="text-muted small">{{ $d->usuario?->persona?->nombre_completo }}</div>
        </td>
        <td>{{ strtoupper($d->versionActual?->extension) }} ({{ $d->versionActual?->peso_legible }})</td>
        <td><span class="badge text-bg-{{ $color }}">{{ $d->estado->nombre_estado }}</span></td>
        <td>{{ $d->versionActual?->numero }}</td>
        <td>{{ $d->created_at->format('d/m/Y') }}</td>
        <td class="text-end">
          <a href="{{ route('documentos.show', $d) }}" class="btn btn-sm btn-outline-primary">Ver</a>
          <form method="POST" action="{{ route('documentos.destroy', $d) }}" class="d-inline"
                onsubmit="return confirm('¿Eliminar este documento?')">
            @csrf @method('DELETE')
            <button class="btn btn-sm btn-outline-danger">Eliminar</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center text-muted py-4">No hay documentos.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>

{{ $docs->links() }}

@endsection