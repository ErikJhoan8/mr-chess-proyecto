@extends('layouts.app')

@section('template_title') Editar Estudiante @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header">
      <i class="bi bi-pencil-square"></i> Editar Estudiante
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('estudiantes.update', $estudiante->id_estudiante) }}">
        @csrf @method('PUT')
        @include('estudiante.form')
      </form>
    </div>
  </div>
</div>
@endsection
