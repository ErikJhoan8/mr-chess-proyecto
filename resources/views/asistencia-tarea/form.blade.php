<div class="row p-2">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Estudiante</label>
      <select name="id_estudiante" class="form-select @error('id_estudiante') is-invalid @enderror">
        <option value="">-- Seleccionar Estudiante --</option>
        @foreach($estudiantes as $estudiante)
          <option value="{{ $estudiante->id_estudiante }}"
            {{ old('id_estudiante', $asistenciaTarea?->id_estudiante) == $estudiante->id_estudiante ? 'selected' : '' }}>
            {{ $estudiante->nombre_completo }}
          </option>
        @endforeach
      </select>
      @error('id_estudiante')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Clase</label>
      <select name="id_clase" class="form-select @error('id_clase') is-invalid @enderror">
        <option value="">-- Seleccionar Clase --</option>
        @foreach($clases as $clase)
          <option value="{{ $clase->id_clase }}"
            {{ old('id_clase', $asistenciaTarea?->id_clase) == $clase->id_clase ? 'selected' : '' }}>
            Clase {{ $clase->numero_clase }} — {{ $clase->tema_clase }}
          </option>
        @endforeach
      </select>
      @error('id_clase')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">¿Asistió?</label>
      <select name="asistencia" class="form-select @error('asistencia') is-invalid @enderror">
        <option value="1" {{ old('asistencia', $asistenciaTarea?->asistencia) == 1 ? 'selected' : '' }}>Sí — Presente</option>
        <option value="0" {{ old('asistencia', $asistenciaTarea?->asistencia) == 0 ? 'selected' : '' }}>No — Ausente</option>
      </select>
      @error('asistencia')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">¿Entregó Tarea?</label>
      <select name="tarea" class="form-select @error('tarea') is-invalid @enderror">
        <option value="1" {{ old('tarea', $asistenciaTarea?->tarea) == 1 ? 'selected' : '' }}>Sí — Entregó</option>
        <option value="0" {{ old('tarea', $asistenciaTarea?->tarea) == 0 ? 'selected' : '' }}>No — No entregó</option>
      </select>
      @error('tarea')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>

  <div class="col-md-12 mt-2">
    <button type="submit" class="btn btn-primary">
      <i class="bi bi-save"></i> Guardar
    </button>
    <a href="{{ route('asistencia-tareas.index') }}" class="btn btn-secondary ms-2">
      <i class="bi bi-arrow-left"></i> Volver
    </a>
  </div>
</div>