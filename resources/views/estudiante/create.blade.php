@extends('layouts.app')

@section('template_title') Nuevo Estudiante @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header">
      <i class="bi bi-people"></i> Registrar Nuevo Estudiante
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('estudiantes.store') }}">
        @csrf
        @include('estudiante.form')
      </form>
    </div>
  </div>
</div>
@endsection
