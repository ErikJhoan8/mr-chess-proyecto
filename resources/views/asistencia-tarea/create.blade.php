@extends('layouts.app')

@section('template_title') Nuevo Registro Asistencia @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header"><i class="bi bi-check2-square"></i> Registrar Asistencia / Tarea</div>
    <div class="card-body">
      <form method="POST" action="{{ route('asistencia-tareas.store') }}">
        @csrf
        @include('asistencia-tarea.form')
      </form>
    </div>
  </div>
</div>
@endsection
