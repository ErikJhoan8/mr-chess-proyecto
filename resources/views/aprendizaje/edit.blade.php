@extends('layouts.app')

@section('template_title') Editar Aprendizaje @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header"><i class="bi bi-pencil-square"></i> Editar Aprendizaje</div>
    <div class="card-body">
      <form method="POST" action="{{ route('aprendizajes.update', $aprendizaje->id_aprendizaje) }}">
        @csrf @method('PUT')
        @include('aprendizaje.form')
      </form>
    </div>
  </div>
</div>
@endsection
