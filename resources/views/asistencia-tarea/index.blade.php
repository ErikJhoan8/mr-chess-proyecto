@extends('layouts.app')

@section('template_title') Asistencia y Tareas @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <span><i class="bi bi-check2-square"></i> Control de Asistencia y Tareas</span>
      @if(Auth::user()->isAdmin())
        <a href="{{ route('asistencia-tareas.create') }}" class="btn btn-primary btn-sm">
          <i class="bi bi-plus-lg"></i> Nuevo Registro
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
              <th>Estudiante</th>
              <th>Clase</th>
              <th>Asistencia</th>
              <th>Tarea</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($asistenciaTareas as $registro)
              <tr>
                <td>{{ ++$i }}</td>
                <td>{{ $registro->estudiante?->nombre_completo ?? 'N/A' }}</td>
                <td>Clase {{ $registro->clase?->numero_clase ?? 'N/A' }} — {{ $registro->clase?->tema_clase ?? '' }}</td>
                <td>
                  @if($registro->asistencia)
                    <span class="badge bg-success"><i class="bi bi-check-lg"></i> Presente</span>
                  @else
                    <span class="badge bg-danger"><i class="bi bi-x-lg"></i> Ausente</span>
                  @endif
                </td>
                <td>
                  @if($registro->tarea)
                    <span class="badge bg-success"><i class="bi bi-check-lg"></i> Entregó</span>
                  @else
                    <span class="badge bg-warning text-dark"><i class="bi bi-x-lg"></i> No entregó</span>
                  @endif
                </td>
                <td>
                  <a href="{{ route('asistencia-tareas.show', $registro->id_asistencia) }}" class="btn btn-sm btn-info text-white" title="Ver detalles">
                    <i class="bi bi-eye"></i>
                  </a>
                  @if(Auth::user()->isAdmin())
                    <a href="{{ route('asistencia-tareas.edit', $registro->id_asistencia) }}" class="btn btn-sm btn-warning" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('asistencia-tareas.destroy', $registro->id_asistencia) }}" method="POST" class="d-inline">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger" title="Eliminar"
                        onclick="return confirm('¿Eliminar este registro?')">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center text-muted">No hay registros de asistencia.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {!! $asistenciaTareas->withQueryString()->links() !!}
    </div>
  </div>
</div>
@endsection
