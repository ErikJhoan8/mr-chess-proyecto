@extends('layouts.app')

@section('template_title') Nuevo Aprendizaje @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header"><i class="bi bi-book"></i> Registrar Aprendizaje</div>
    <div class="card-body">
      <form method="POST" action="{{ route('aprendizajes.store') }}">
        @csrf
        @include('aprendizaje.form')
      </form>
    </div>
  </div>
</div>
@endsection
