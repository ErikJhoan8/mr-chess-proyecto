<div class="row p-2">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Fecha de Pago</label>
      <input type="date" name="fecha_pago"
        class="form-control @error('fecha_pago') is-invalid @enderror"
        value="{{ old('fecha_pago', $pago?->fecha_pago ? $pago->fecha_pago->format('Y-m-d') : '') }}">
      @error('fecha_pago')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Monto (Bs.)</label>
      <input type="number" step="0.01" name="monto"
        class="form-control @error('monto') is-invalid @enderror"
        value="{{ old('monto', $pago?->monto) }}"
        placeholder="Ej: 90.00">
      @error('monto')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Estudiante</label>
      <select name="id_estudiante" class="form-select @error('id_estudiante') is-invalid @enderror">
        <option value="">-- Seleccionar Estudiante --</option>
        @foreach($estudiantes as $estudiante)
          <option value="{{ $estudiante->id_estudiante }}"
            {{ old('id_estudiante', $pago?->id_estudiante) == $estudiante->id_estudiante ? 'selected' : '' }}>
            {{ $estudiante->nombre_completo }}
          </option>
        @endforeach
      </select>
      @error('id_estudiante')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Cobrado por (Empleado)</label>
      <select name="id_empleado" class="form-select @error('id_empleado') is-invalid @enderror">
        <option value="">-- Seleccionar Empleado --</option>
        @foreach($empleados as $empleado)
          <option value="{{ $empleado->id_empleado }}"
            {{ old('id_empleado', $pago?->id_empleado) == $empleado->id_empleado ? 'selected' : '' }}>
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
    <a href="{{ route('pagos.index') }}" class="btn btn-secondary ms-2">
      <i class="bi bi-arrow-left"></i> Volver
    </a>
  </div>
</div>