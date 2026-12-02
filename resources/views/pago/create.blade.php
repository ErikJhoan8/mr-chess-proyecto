@extends('layouts.app')

@section('template_title') Nuevo Pago @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header"><i class="bi bi-currency-dollar"></i> Registrar Pago</div>
    <div class="card-body">
      <form method="POST" action="{{ route('pagos.store') }}">
        @csrf
        @include('pago.form')
      </form>
    </div>
  </div>
</div>
@endsection
