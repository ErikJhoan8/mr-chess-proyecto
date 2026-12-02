@extends('layouts.app')

@section('template_title') Pagos @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <span><i class="bi bi-currency-dollar"></i> Control de Pagos</span>
      @if(Auth::user()->isAdmin())
        <a href="{{ route('pagos.create') }}" class="btn btn-primary btn-sm">
          <i class="bi bi-plus-lg"></i> Nuevo Pago
        </a>
      @else
        <span class="badge bg-secondary"><i class="bi bi-lock"></i> Solo lectura</span>
      @endif
    </div>
    <div class="card-body">
      <div class="table-responsive">
        <table class="table table-striped table-hover align-middle">
          <thead class="table-dark">
            <tr>
              <th>#</th>
              <th>Fecha de Pago</th>
              <th>Monto (Bs.)</th>
              <th>Estudiante</th>
              <th>Cobrado por</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($pagos as $pago)
              <tr>
                <td>{{ ++$i }}</td>
                <td>{{ $pago->fecha_pago ? $pago->fecha_pago->format('d/m/Y') : '' }}</td>
                <td><strong class="text-success">Bs. {{ number_format($pago->monto, 2) }}</strong></td>
                <td>{{ $pago->estudiante?->nombre_completo ?? 'N/A' }}</td>
                <td>{{ $pago->empleado?->nombre_completo ?? 'N/A' }}</td>
                <td>
                  <a href="{{ route('pagos.show', $pago->id_pago) }}" class="btn btn-sm btn-info text-white" title="Ver detalles">
                    <i class="bi bi-eye"></i>
                  </a>
                  @if(Auth::user()->isAdmin())
                    <a href="{{ route('pagos.edit', $pago->id_pago) }}" class="btn btn-sm btn-warning" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('pagos.destroy', $pago->id_pago) }}" method="POST" class="d-inline">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger" title="Eliminar"
                        onclick="return confirm('¿Eliminar este pago?')">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center text-muted">No hay pagos registrados.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {!! $pagos->withQueryString()->links() !!}
    </div>
  </div>
</div>
@endsection
