<div class="row p-2">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label for="nombre_completo" class="form-label fw-semibold">Nombre Completo</label>
      <input type="text" name="nombre_completo"
        class="form-control @error('nombre_completo') is-invalid @enderror"
        value="{{ old('nombre_completo', $empleado?->nombre_completo) }}"
        placeholder="Ej: Juan Pérez">
      @error('nombre_completo')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label for="rol" class="form-label fw-semibold">Rol</label>
      <input type="text" name="rol"
        class="form-control @error('rol') is-invalid @enderror"
        value="{{ old('rol', $empleado?->rol) }}"
        placeholder="Ej: Profesor">
      @error('rol')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label for="telefono" class="form-label fw-semibold">Teléfono</label>
      <input type="text" name="telefono"
        class="form-control @error('telefono') is-invalid @enderror"
        value="{{ old('telefono', $empleado?->telefono) }}"
        placeholder="Ej: 63896944">
      @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>

  <div class="col-md-12 mt-2">
    <button type="submit" class="btn btn-primary">
      <i class="bi bi-save"></i> Guardar
    </button>
    <a href="{{ route('empleados.index') }}" class="btn btn-secondary ms-2">
      <i class="bi bi-arrow-left"></i> Volver
    </a>
  </div>
</div>