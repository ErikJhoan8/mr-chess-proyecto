@extends('layouts.app')

@section('template_title') Detalle Empleado @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <span><i class="bi bi-person-badge"></i> Detalle del Empleado</span>
      <a href="{{ route('empleados.index') }}" class="btn btn-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Volver
      </a>
    </div>
    <div class="card-body">
      <table class="table table-bordered w-auto">
        <tr><th>ID</th><td>{{ $empleado->id_empleado }}</td></tr>
        <tr><th>Nombre Completo</th><td>{{ $empleado->nombre_completo }}</td></tr>
        <tr><th>Rol</th><td><span class="badge bg-secondary">{{ $empleado->rol }}</span></td></tr>
        <tr><th>Teléfono</th><td>{{ $empleado->telefono }}</td></tr>
      </table>
      @if(Auth::user()->isAdmin())
        <a href="{{ route('empleados.edit', $empleado->id_empleado) }}" class="btn btn-warning">
          <i class="bi bi-pencil"></i> Editar
        </a>
      @endif
    </div>
  </div>
</div>
@endsection
