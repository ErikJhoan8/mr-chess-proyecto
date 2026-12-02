<div class="row p-2">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label fw-semibold">N° de Clase</label>
      <input type="number" name="numero_clase"
        class="form-control @error('numero_clase') is-invalid @enderror"
        value="{{ old('numero_clase', $clase?->numero_clase) }}">
      @error('numero_clase')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Fecha de Clase</label>
      <input type="date" name="fecha_clase"
        class="form-control @error('fecha_clase') is-invalid @enderror"
        value="{{ old('fecha_clase', $clase?->fecha_clase ? $clase->fecha_clase->format('Y-m-d') : '') }}">
      @error('fecha_clase')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="row">
      <div class="col-md-6 form-group mb-3">
        <label class="form-label fw-semibold">Hora Inicio</label>
        <input type="time" name="hora_inicio"
          class="form-control @error('hora_inicio') is-invalid @enderror"
          value="{{ old('hora_inicio', $clase?->hora_inicio) }}">
        @error('hora_inicio')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
      <div class="col-md-6 form-group mb-3">
        <label class="form-label fw-semibold">Hora Fin</label>
        <input type="time" name="hora_fin"
          class="form-control @error('hora_fin') is-invalid @enderror"
          value="{{ old('hora_fin', $clase?->hora_fin) }}">
        @error('hora_fin')<div class="invalid-feedback">{{ $message }}</div>@enderror
      </div>
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Tema de Clase</label>
      <input type="text" name="tema_clase"
        class="form-control @error('tema_clase') is-invalid @enderror"
        value="{{ old('tema_clase', $clase?->tema_clase) }}"
        placeholder="Ej: Movimiento del Peón">
      @error('tema_clase')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">¿Es Reposición?</label>
      <select name="reposicion" class="form-select @error('reposicion') is-invalid @enderror">
        <option value="0" {{ old('reposicion', $clase?->reposicion) == 0 ? 'selected' : '' }}>No</option>
        <option value="1" {{ old('reposicion', $clase?->reposicion) == 1 ? 'selected' : '' }}>Sí</option>
      </select>
      @error('reposicion')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Empleado (Profesor)</label>
      <select name="id_empleado" class="form-select @error('id_empleado') is-invalid @enderror">
        <option value="">-- Seleccionar --</option>
        @foreach($empleados as $empleado)
          <option value="{{ $empleado->id_empleado }}"
            {{ old('id_empleado', $clase?->id_empleado) == $empleado->id_empleado ? 'selected' : '' }}>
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
    <a href="{{ route('clases.index') }}" class="btn btn-secondary ms-2">
      <i class="bi bi-arrow-left"></i> Volver
    </a>
  </div>
</div>