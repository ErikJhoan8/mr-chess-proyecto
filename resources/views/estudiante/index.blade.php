@extends('layouts.app')

@section('template_title') Estudiantes @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <span><i class="bi bi-people"></i> Lista de Estudiantes</span>
      @if(Auth::user()->isAdmin())
        <a href="{{ route('estudiantes.create') }}" class="btn btn-primary btn-sm">
          <i class="bi bi-plus-lg"></i> Nuevo Estudiante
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
              <th>Nombre Completo</th>
              <th>Fecha Nacimiento</th>
              <th>Usuario Lichess</th>
              <th>Teléfono</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($estudiantes as $estudiante)
              <tr>
                <td>{{ ++$i }}</td>
                <td>{{ $estudiante->nombre_completo }}</td>
                <td>{{ $estudiante->fecha_nacimiento ? $estudiante->fecha_nacimiento->format('d/m/Y') : '' }}</td>
                <td><span class="text-primary font-monospace fw-bold">{{ $estudiante->usuario_lichess }}</span></td>
                <td>{{ $estudiante->telefono }}</td>
                <td>
                  <a href="{{ route('estudiantes.show', $estudiante->id_estudiante) }}" class="btn btn-sm btn-info text-white" title="Ver detalles">
                    <i class="bi bi-eye"></i>
                  </a>
                  @if(Auth::user()->isAdmin())
                    <a href="{{ route('estudiantes.edit', $estudiante->id_estudiante) }}" class="btn btn-sm btn-warning" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('estudiantes.destroy', $estudiante->id_estudiante) }}" method="POST" class="d-inline">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger" title="Eliminar"
                        onclick="return confirm('¿Eliminar este estudiante?')">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="6" class="text-center text-muted">No hay estudiantes registrados.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {!! $estudiantes->withQueryString()->links() !!}
    </div>
  </div>
</div>
@endsection
