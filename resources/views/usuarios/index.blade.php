@extends('layouts.app')
@section('title', 'Usuarios')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
  <h1 class="h3 mb-0">Usuarios</h1>
  <a href="{{ route('usuarios.create') }}" class="btn btn-primary">+ Crear usuario</a>
</div>

<form method="GET" class="card mb-3">
  <div class="card-body">
    <div class="row g-2">
      <div class="col-md-9">
        <label for="q" class="form-label">Consulta</label>
        <input type="text" name="q" id="q" class="form-control" value="{{ request('q') }}" placeholder="Documento exacto, nombre o usuario...">
      </div>
      <div class="col-md-3 d-flex align-items-end gap-2">
        <button class="btn btn-secondary">⌕ Buscar</button>
        <a class="btn btn-outline-secondary" href="{{ route('usuarios.index') }}">Limpiar</a>
      </div>
    </div>
  </div>
</form>

<div class="table-responsive">
  <table class="table table-hover align-middle">
    <thead class="table-light">
      <tr>
        <th>Persona</th>
        <th>Identificación</th>
        <th>Usuario</th>
        <th>Rol</th>
        <th>Estado</th>
        <th>Acciones</th>
      </tr>
    </thead>
    <tbody>
    @forelse ($usuarios as $u)
      <tr>
        <td class="nom">{{ $u->persona->nombre_completo }}<small class="d-block text-muted">{{ $u->persona->per_correo }}</small></td>
        <td>{{ $u->persona->per_tipo_documento }} {{ $u->persona->per_numero_documento }}</td>
        <td>{{ $u->username }}</td>
        <td>{{ $u->rol->nombre_rol }}</td>
        <td><span class="badge {{ $u->estado->nombre_estado === 'Activo' ? 'bg-success' : 'bg-danger' }}">{{ $u->estado->nombre_estado }}</span></td>
        <td>
          <div class="d-flex gap-2">
            <a class="btn btn-sm btn-outline-primary" href="{{ route('usuarios.edit', $u) }}" title="Editar">✎</a>
          </div>
        </td>
      </tr>
    @empty
      <tr><td colspan="6" class="text-center text-muted py-4">Sin resultados.</td></tr>
    @endforelse
    </tbody>
  </table>
</div>

<div class="d-flex justify-content-between align-items-center mt-3">
  <span>{{ $usuarios->count() }} registros en esta página.</span>
  <nav aria-label="Paginación de usuarios">
    <ul class="pagination mb-0">
      <li class="page-item {{ $usuarios->onFirstPage() ? 'disabled' : '' }}">
        <a class="page-link" href="{{ $usuarios->previousPageUrl() }}">‹ Anterior</a>
      </li>
      <li class="page-item {{ $usuarios->hasMorePages() ? '' : 'disabled' }}">
        <a class="page-link" href="{{ $usuarios->nextPageUrl() }}">Siguiente ›</a>
      </li>
    </ul>
  </nav>
</div>
@endsection
