@extends('layouts.app')

@section('template_title') Aprendizaje @endsection

@section('content')
<div class="container-fluid">
  <div class="card">
    <div class="card-header d-flex justify-content-between align-items-center">
      <span><i class="bi bi-book"></i> Registro de Aprendizaje</span>
      @if(Auth::user()->isAdmin())
        <a href="{{ route('aprendizajes.create') }}" class="btn btn-primary btn-sm">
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
              <th>Módulo</th>
              <th>Temas</th>
              <th>Estudiante</th>
              <th>Empleado</th>
              <th>Acciones</th>
            </tr>
          </thead>
          <tbody>
            @forelse ($aprendizajes as $aprendizaje)
              <tr>
                <td>{{ ++$i }}</td>
                <td><span class="badge bg-primary">{{ $aprendizaje->modulo }}</span></td>
                <td>{{ $aprendizaje->temas }}</td>
                <td>{{ $aprendizaje->estudiante?->nombre_completo ?? 'N/A' }}</td>
                <td>{{ $aprendizaje->empleado?->nombre_completo ?? 'N/A' }}</td>
                <td>
                  <a href="{{ route('aprendizajes.show', $aprendizaje->id_aprendizaje) }}" class="btn btn-sm btn-info text-white" title="Ver detalles">
                    <i class="bi bi-eye"></i>
                  </a>
                  @if(Auth::user()->isAdmin())
                    <a href="{{ route('aprendizajes.edit', $aprendizaje->id_aprendizaje) }}" class="btn btn-sm btn-warning" title="Editar">
                      <i class="bi bi-pencil"></i>
                    </a>
                    <form action="{{ route('aprendizajes.destroy', $aprendizaje->id_aprendizaje) }}" method="POST" class="d-inline">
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
              <tr><td colspan="6" class="text-center text-muted">No hay registros de aprendizaje.</td></tr>
            @endforelse
          </tbody>
        </table>
      </div>
      {!! $aprendizajes->withQueryString()->links() !!}
    </div>
  </div>
</div>
@endsection
