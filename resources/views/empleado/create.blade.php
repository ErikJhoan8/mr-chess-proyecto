@extends('layouts.app')

@section('template_title') Nuevo Empleado @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header">
      <i class="bi bi-person-badge"></i> Registrar Nuevo Empleado
    </div>
    <div class="card-body">
      <form method="POST" action="{{ route('empleados.store') }}">
        @csrf
        @include('empleado.form')
      </form>
    </div>
  </div>
</div>
@endsection
