@extends('layouts.app')

@section('template_title') Editar Pago @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header"><i class="bi bi-pencil-square"></i> Editar Pago</div>
    <div class="card-body">
      <form method="POST" action="{{ route('pagos.update', $pago->id_pago) }}">
        @csrf @method('PUT')
        @include('pago.form')
      </form>
    </div>
  </div>
</div>
@endsection
