<div class="row p-2">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Módulo</label>
      <input type="text" name="modulo"
        class="form-control @error('modulo') is-invalid @enderror"
        value="{{ old('modulo', $aprendizaje?->modulo) }}"
        placeholder="Ej: PEÓN">
      @error('modulo')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Temas</label>
      <input type="text" name="temas"
        class="form-control @error('temas') is-invalid @enderror"
        value="{{ old('temas', $aprendizaje?->temas) }}"
        placeholder="Ej: Movimiento del peón">
      @error('temas')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Estudiante</label>
      <select name="id_estudiante" class="form-select @error('id_estudiante') is-invalid @enderror">
        <option value="">-- Seleccionar Estudiante --</option>
        @foreach($estudiantes as $estudiante)
          <option value="{{ $estudiante->id_estudiante }}"
            {{ old('id_estudiante', $aprendizaje?->id_estudiante) == $estudiante->id_estudiante ? 'selected' : '' }}>
            {{ $estudiante->nombre_completo }}
          </option>
        @endforeach
      </select>
      @error('id_estudiante')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Empleado (Instructor)</label>
      <select name="id_empleado" class="form-select @error('id_empleado') is-invalid @enderror">
        <option value="">-- Seleccionar Empleado --</option>
        @foreach($empleados as $empleado)
          <option value="{{ $empleado->id_empleado }}"
            {{ old('id_empleado', $aprendizaje?->id_empleado) == $empleado->id_empleado ? 'selected' : '' }}>
            {{ $empleado->nombre_completo }} ({{ $empleado->rol }})
          </option>
        @endforeach
      </select>
      @error('id_empleado')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>

  <div class="col-md-12 mt-2">
    <button type="submit" class="btn btn-primary">
      <i class="bi bi-save"></i> Guardar
    </button>
    <a href="{{ route('aprendizajes.index') }}" class="btn btn-secondary ms-2">
      <i class="bi bi-arrow-left"></i> Volver
    </a>
  </div>
</div>