@extends('layouts.app')

@section('template_title') Detalle Pago @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between">
      <span><i class="bi bi-currency-dollar"></i> Detalle del Pago</span>
      <a href="{{ route('pagos.index') }}" class="btn btn-secondary btn-sm"><i class="bi bi-arrow-left"></i> Volver</a>
    </div>
    <div class="card-body">
      <table class="table table-bordered w-auto">
        <tr><th>ID</th><td>{{ $pago->id_pago }}</td></tr>
        <tr><th>Fecha de Pago</th><td>{{ $pago->fecha_pago ? $pago->fecha_pago->format('d/m/Y') : '' }}</td></tr>
        <tr><th>Monto</th><td><strong class="text-success">Bs. {{ number_format($pago->monto, 2) }}</strong></td></tr>
        <tr><th>Estudiante</th><td>{{ $pago->estudiante?->nombre_completo ?? 'N/A' }}</td></tr>
        <tr><th>Cobrado por</th><td>{{ $pago->empleado?->nombre_completo ?? 'N/A' }}</td></tr>
      </table>
      @if(Auth::user()->isAdmin())
        <a href="{{ route('pagos.edit', $pago->id_pago) }}" class="btn btn-warning">
          <i class="bi bi-pencil"></i> Editar
        </a>
      @endif
    </div>
  </div>
</div>
@endsection
