@extends('layouts.app')

@section('template_title') Editar Empleado @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header">
      <i class="bi bi-pencil-square"></i> Editar Empleado
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('empleados.update', $empleado->id_empleado) }}">
        @csrf @method('PUT')
        @include('empleado.form')
      </form>
    </div>
  </div>
</div>
@endsection
