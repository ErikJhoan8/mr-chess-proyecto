@extends('layouts.app')

@section('template_title') Detalle Clase @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <span><i class="bi bi-journal-bookmark"></i> Detalle de la Clase</span>
      <a href="{{ route('clases.index') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>
    <div class="card-body">
      <table class="table table-bordered w-auto">
        <tr><th>ID</th><td>{{ $clase->id_clase }}</td></tr>
        <tr><th>N° Clase</th><td>{{ $clase->numero_clase }}</td></tr>
        <tr><th>Fecha</th><td>{{ $clase->fecha_clase ? $clase->fecha_clase->format('d/m/Y') : '' }}</td></tr>
        <tr><th>Horario</th><td>{{ $clase->hora_inicio }} - {{ $clase->hora_fin }}</td></tr>
        <tr><th>Tema</th><td>{{ $clase->tema_clase }}</td></tr>
        <tr><th>Reposición</th><td>{{ $clase->reposicion ? 'Sí' : 'No' }}</td></tr>
        <tr><th>Empleado</th><td>{{ $clase->empleado?->nombre_completo ?? 'N/A' }}</td></tr>
      </table>
      @if(Auth::user()->isAdmin())
        <a href="{{ route('clases.edit', $clase->id_clase) }}" class="btn btn-warning">
          <i class="bi bi-pencil"></i> Editar
        </a>
      @endif
    </div>
  </div>
</div>
@endsection
