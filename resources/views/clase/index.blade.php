@extends('layouts.app')

@section('template_title') Clases @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <span><i class="bi bi-journal-bookmark"></i> Lista de Clases</span>
      @if(Auth::user()->isAdmin())
        <a href="{{ route('clases.create') }}" class="btn btn-primary btn-sm">
          <i class="bi bi-plus-lg"></i> Nueva Clase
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
              <th>N° Clase</th>
              <th>Fecha</th>
              <th>Horario</th>
              <th>Tema</th>
              <th>Reposición</th>
              <th>Empleado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($clases as $clase)
              <tr>
                <td>{{ ++$i }}</td>
                <td>{{ $clase->numero_clase }}</td>
                <td>{{ $clase->fecha_clase ? $clase->fecha_clase->format('d/m/Y') : '' }}</td>
                <td>{{ $clase->hora_inicio }} - {{ $clase->hora_fin }}</td>
                <td>{{ $clase->tema_clase }}</td>
                <td>
                  @if($clase->reposicion)
                    <span class="badge bg-warning text-dark">Sí</span>
                  @else
                    <span class="badge bg-success">No</span>
                  @endif
                </td>
                <td>{{ $clase->empleado?->nombre_completo ?? 'N/A' }}</td>
                <td>
                  <a href="{{ route('clases.show', $clase->id_clase) }}" class="btn btn-sm btn-info text-white" title="Ver detalles">
                    <i class="bi bi-eye"></i>
                  </a>
                  @if(Auth::user()->isAdmin())
                    <a href="{{ route('clases.edit', $clase->id_clase) }}" class="btn btn-sm btn-warning" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('clases.destroy', $clase->id_clase) }}" method="POST" class="d-inline">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger" title="Eliminar"
                        onclick="return confirm('¿Eliminar esta clase?')">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="8" class="text-center text-muted">No hay clases registradas.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {!! $clases->withQueryString()->links() !!}
    </div>
  </div>
</div>
@endsection
