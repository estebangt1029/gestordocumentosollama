@extends('layouts.app')
@section('title', 'Subir documento')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Subir documento</h1>
  <a href="{{ route('documentos.index') }}" class="btn btn-secondary">← Volver</a>
</div>

<div class="card">
  <div class="card-body">
    <form method="POST" action="{{ route('documentos.store') }}" enctype="multipart/form-data">
      @csrf
      <div class="mb-3">
        <label for="archivo" class="form-label">Archivo</label>
        <input type="file" name="archivo" id="archivo" class="form-control @error('archivo') is-invalid @enderror" required>
        @error('archivo')
          <div class="invalid-feedback">{{ $message }}</div>
        @enderror
      </div>
      <div class="mb-3">
        <label for="nombre" class="form-label">Nombre (opcional)</label>
        <input type="text" name="nombre" id="nombre" class="form-control" value="{{ old('nombre') }}">
      </div>
      <div class="mb-3">
        <label for="observaciones" class="form-label">Observaciones</label>
        <textarea name="observaciones" id="observaciones" rows="3" class="form-control">{{ old('observaciones') }}</textarea>
      </div>
      <button type="submit" class="btn btn-primary">Subir documento</button>
    </form>
  </div>
</div>
@endsection
