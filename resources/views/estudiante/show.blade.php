@extends('layouts.app')

@section('template_title') Detalle Estudiante @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <span><i class="bi bi-people"></i> Detalle del Estudiante</span>
      <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Volver
      </a>
    </div>
    <div class="card-body">
      <table class="table table-bordered w-auto">
        <tr><th>ID</th><td>{{ $estudiante->id_estudiante }}</td></tr>
        <tr><th>Nombre Completo</th><td>{{ $estudiante->nombre_completo }}</td></tr>
        <tr><th>Fecha de Nacimiento</th><td>{{ $estudiante->fecha_nacimiento ? $estudiante->fecha_nacimiento->format('d/m/Y') : '' }}</td></tr>
        <tr><th>Usuario Lichess</th><td><span class="text-primary font-monospace fw-bold">{{ $estudiante->usuario_lichess }}</span></td></tr>
        <tr><th>Teléfono</th><td>{{ $estudiante->telefono }}</td></tr>
      </table>
      @if(Auth::user()->isAdmin())
        <a href="{{ route('estudiantes.edit', $estudiante->id_estudiante) }}" class="btn btn-warning">
          <i class="bi bi-pencil"></i> Editar
        </a>
      @endif
    </div>
  </div>
</div>
@endsection
