@extends('layouts.app')

@section('template_title') Nueva Clase @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header"><i class="bi bi-journal-bookmark"></i> Registrar Nueva Clase</div>
    <div class="card-body">
      <form method="POST" action="{{ route('clases.store') }}">
        @csrf
        @include('clase.form')
      </form>
    </div>
  </div>
</div>
@endsection
