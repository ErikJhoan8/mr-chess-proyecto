@extends('layouts.app')

@section('template_title') Detalle Aprendizaje @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <span><i class="bi bi-book"></i> Detalle del Aprendizaje</span>
      <a href="{{ route('aprendizajes.index') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>
    <div class="card-body">
      <table class="table table-bordered w-auto">
        <tr><th>ID</th><td>{{ $aprendizaje->id_aprendizaje }}</td></tr>
        <tr><th>Módulo</th><td><span class="badge bg-primary">{{ $aprendizaje->modulo }}</span></td></tr>
        <tr><th>Temas</th><td>{{ $aprendizaje->temas }}</td></tr>
        <tr><th>Estudiante</th><td>{{ $aprendizaje->estudiante?->nombre_completo ?? 'N/A' }}</td></tr>
        <tr><th>Empleado</th><td>{{ $aprendizaje->empleado?->nombre_completo ?? 'N/A' }}</td></tr>
      </table>
      @if(Auth::user()->isAdmin())
        <a href="{{ route('aprendizajes.edit', $aprendizaje->id_aprendizaje) }}" class="btn btn-warning">
          <i class="bi bi-pencil"></i> Editar
        </a>
      @endif
    </div>
  </div>
</div>
@endsection
