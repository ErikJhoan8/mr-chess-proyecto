<div class="row p-2">
  <div class="col-md-6">
    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Nombre Completo</label>
      <input type="text" name="nombre_completo"
        class="form-control @error('nombre_completo') is-invalid @enderror"
        value="{{ old('nombre_completo', $estudiante?->nombre_completo) }}"
        placeholder="Ej: Isabel Silicuana">
      @error('nombre_completo')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Fecha de Nacimiento</label>
      <input type="date" name="fecha_nacimiento"
        class="form-control @error('fecha_nacimiento') is-invalid @enderror"
        value="{{ old('fecha_nacimiento', $estudiante?->fecha_nacimiento ? $estudiante->fecha_nacimiento->format('Y-m-d') : '') }}">
      @error('fecha_nacimiento')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Usuario Lichess</label>
      <input type="text" name="usuario_lichess"
        class="form-control @error('usuario_lichess') is-invalid @enderror"
        value="{{ old('usuario_lichess', $estudiante?->usuario_lichess) }}"
        placeholder="Ej: Isabel_chess">
      @error('usuario_lichess')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>

    <div class="form-group mb-3">
      <label class="form-label fw-semibold">Teléfono</label>
      <input type="text" name="telefono"
        class="form-control @error('telefono') is-invalid @enderror"
        value="{{ old('telefono', $estudiante?->telefono) }}"
        placeholder="Ej: 71234567">
      @error('telefono')<div class="invalid-feedback">{{ $message }}</div>@enderror
    </div>
  </div>

  <div class="col-md-12 mt-2">
    <button type="submit" class="btn btn-primary">
      <i class="bi bi-save"></i> Guardar
    </button>
    <a href="{{ route('estudiantes.index') }}" class="btn btn-secondary ms-2">
      <i class="bi bi-arrow-left"></i> Volver
    </a>
  </div>
</div>