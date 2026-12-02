@extends('layouts.app')

@section('template_title') Detalle Asistencia @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <span><i class="bi bi-check2-square"></i> Detalle de Asistencia / Tarea</span>
      <a href="{{ route('asistencia-tareas.index') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>
    <div class="card-body">
      <table class="table table-bordered w-auto">
        <tr><th>ID</th><td>{{ $asistenciaTarea->id_asistencia }}</td></tr>
        <tr><th>Estudiante</th><td>{{ $asistenciaTarea->estudiante?->nombre_completo ?? 'N/A' }}</td></tr>
        <tr><th>Clase</th><td>Clase {{ $asistenciaTarea->clase?->numero_clase ?? 'N/A' }} — {{ $asistenciaTarea->clase?->tema_clase ?? '' }}</td></tr>
        <tr><th>Asistencia</th><td>{{ $asistenciaTarea->asistencia ? 'Presente' : 'Ausente' }}</td></tr>
        <tr><th>Tarea</th><td>{{ $asistenciaTarea->tarea ? 'Entregó' : 'No entregó' }}</td></tr>
      </table>
      @if(Auth::user()->isAdmin())
        <a href="{{ route('asistencia-tareas.edit', $asistenciaTarea->id_asistencia) }}" class="btn btn-warning">
          <i class="bi bi-pencil"></i> Editar
        </a>
      @endif
    </div>
  </div>
</div>
@endsection
