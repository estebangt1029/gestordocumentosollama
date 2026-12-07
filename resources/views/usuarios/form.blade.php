@extends('layouts.app')
@php $edit = $usuario->exists; $p = $usuario->persona; @endphp
@section('title', $edit ? 'Editar usuario' : 'Crear usuario')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <div>
    <h1 class="h3 mb-0">{{ $edit ? 'Editar usuario' : 'Crear usuario' }}</h1>
    <p class="text-muted mb-0">Datos de la persona y credenciales de acceso.</p>
  </div>
  <a href="{{ route('usuarios.index') }}" class="btn btn-secondary">← Volver</a>
</div>

<div class="card">
  <div class="card-body">
    <form method="POST" action="{{ $edit ? route('usuarios.update', $usuario) : route('usuarios.store') }}">
      @csrf
      @if ($edit) @method('PUT') @endif

      <div class="row g-3 mb-4">
        <div class="col-md-6">
          <label for="per_nombre" class="form-label">Nombres</label>
          <input type="text" name="per_nombre" id="per_nombre" class="form-control @error('per_nombre') is-invalid @enderror" value="{{ old('per_nombre', $p?->per_nombre) }}">
          @error('per_nombre')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-6">
          <label for="per_apellidos" class="form-label">Apellidos</label>
          <input type="text" name="per_apellidos" id="per_apellidos" class="form-control @error('per_apellidos') is-invalid @enderror" value="{{ old('per_apellidos', $p?->per_apellidos) }}">
          @error('per_apellidos')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-6">
          <label for="per_tipo_documento" class="form-label">Tipo de documento</label>
          <select name="per_tipo_documento" id="per_tipo_documento" class="form-select @error('per_tipo_documento') is-invalid @enderror">
            @foreach (['CC', 'CE', 'TI', 'PAS', 'NIT'] as $t)
              <option @selected(old('per_tipo_documento', $p?->per_tipo_documento) == $t)>{{ $t }}</option>
            @endforeach
          </select>
          @error('per_tipo_documento')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-6">
          <label for="per_numero_documento" class="form-label">Número de documento</label>
          <input type="text" name="per_numero_documento" id="per_numero_documento" class="form-control @error('per_numero_documento') is-invalid @enderror" value="{{ old('per_numero_documento', $p?->per_numero_documento) }}">
          @error('per_numero_documento')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-6">
          <label for="per_correo" class="form-label">Correo</label>
          <input type="email" name="per_correo" id="per_correo" class="form-control @error('per_correo') is-invalid @enderror" value="{{ old('per_correo', $p?->per_correo) }}">
          @error('per_correo')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-6">
          <label for="per_telefono" class="form-label">Teléfono</label>
          <input type="text" name="per_telefono" id="per_telefono" class="form-control @error('per_telefono') is-invalid @enderror" value="{{ old('per_telefono', $p?->per_telefono) }}">
          @error('per_telefono')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-6">
          <label for="username" class="form-label">Usuario</label>
          <input type="text" name="username" id="username" class="form-control @error('username') is-invalid @enderror" value="{{ old('username', $usuario->username) }}">
          @error('username')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-6">
          <label for="password" class="form-label">{{ $edit ? 'Nueva contraseña (opcional)' : 'Contraseña' }}</label>
          <input type="password" name="password" id="password" class="form-control @error('password') is-invalid @enderror">
          @error('password')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-6">
          <label for="rol_id" class="form-label">Rol</label>
          <select name="rol_id" id="rol_id" class="form-select @error('rol_id') is-invalid @enderror">
            @foreach ($roles as $r)
              <option value="{{ $r->id }}" @selected(old('rol_id', $usuario->rol_id) == $r->id)>{{ $r->nombre_rol }}</option>
            @endforeach
          </select>
          @error('rol_id')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
        <div class="col-md-6">
          <label for="estado_id" class="form-label">Estado</label>
          <select name="estado_id" id="estado_id" class="form-select @error('estado_id') is-invalid @enderror">
            @foreach ($estados as $e)
              <option value="{{ $e->id }}" @selected(old('estado_id', $usuario->estado_id) == $e->id)>{{ $e->nombre_estado }}</option>
            @endforeach
          </select>
          @error('estado_id')
            <div class="invalid-feedback">{{ $message }}</div>
          @enderror
        </div>
      </div>
      <button type="submit" class="btn btn-primary">{{ $edit ? 'Guardar cambios' : 'Crear usuario' }}</button>
    </form>
  </div>
</div>
@endsection
