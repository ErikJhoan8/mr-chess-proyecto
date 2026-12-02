@extends('layouts.app')

@section('template_title') Editar Clase @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header"><i class="bi bi-pencil-square"></i> Editar Clase</div>
    <div class="card-body">
      <form method="POST" action="{{ route('clases.update', $clase->id_clase) }}">
        @csrf @method('PUT')
        @include('clase.form')
      </form>
    </div>
  </div>
</div>
@endsection
