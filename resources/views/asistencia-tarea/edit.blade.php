@extends('layouts.app')

@section('template_title') Editar Asistencia @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header"><i class="bi bi-pencil-square"></i> Editar Asistencia / Tarea</div>
    <div class="card-body">
      <form method="POST" action="{{ route('asistencia-tareas.update', $asistenciaTarea->id_asistencia) }}">
        @csrf @method('PUT')
        @include('asistencia-tarea.form')
      </form>
    </div>
  </div>
</div>
@endsection
