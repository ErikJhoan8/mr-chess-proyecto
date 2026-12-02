@extends('layouts.app')

@section('template_title') Empleados @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <span><i class="bi bi-person-badge"></i> Lista de Empleados</span>
      @if(Auth::user()->isAdmin())
        <a href="{{ route('empleados.create') }}" class="btn btn-primary btn-sm">
          <i class="bi bi-plus-lg"></i> Nuevo Empleado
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
              <th>Rol</th>
              <th>Teléfono</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($empleados as $empleado)
              <tr>
                <td>{{ ++$i }}</td>
                <td>{{ $empleado->nombre_completo }}</td>
                <td><span class="badge bg-secondary">{{ $empleado->rol }}</span></td>
                <td>{{ $empleado->telefono }}</td>
                <td>
                  <a href="{{ route('empleados.show', $empleado->id_empleado) }}" class="btn btn-sm btn-info text-white" title="Ver detalles">
                    <i class="bi bi-eye"></i>
                  </a>
                  @if(Auth::user()->isAdmin())
                    <a href="{{ route('empleados.edit', $empleado->id_empleado) }}" class="btn btn-sm btn-warning" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('empleados.destroy', $empleado->id_empleado) }}" method="POST" class="d-inline">
                      @csrf @method('DELETE')
                      <button type="submit" class="btn btn-sm btn-danger" title="Eliminar"
                        onclick="return confirm('¿Eliminar este empleado?')">
                        <i class="bi bi-trash"></i>
                      </button>
                    </form>
                  @endif
                </td>
              </tr>
            @empty
              <tr><td colspan="5" class="text-center text-muted">No hay empleados registrados.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {!! $empleados->withQueryString()->links() !!}
    </div>
  </div>
</div>
@endsection
