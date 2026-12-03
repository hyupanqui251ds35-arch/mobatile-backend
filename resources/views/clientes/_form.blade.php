<div class="grid">
    <label>DNI
        <input name="dni" value="{{ old('dni', $cliente->dni) }}" maxlength="8"
               @error('dni') aria-invalid="true" @enderror>
        @error('dni') <small>{{ $message }}</small> @enderror
    </label>

    <label>Celular
        <input name="telefono" maxlength="9" value="{{ old('telefono', $cliente->telefono) }}"
               @error('telefono') aria-invalid="true" @enderror>
        @error('telefono') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Nombres completos
        <input name="nombres" value="{{ old('nombres', $cliente->nombres) }}"
               @error('nombres') aria-invalid="true" @enderror>
        @error('nombres') <small>{{ $message }}</small> @enderror
    </label>

    <label>Ciudad
        <input name="ciudad" value="{{ old('ciudad', $cliente->ciudad ?: 'Cusco') }}"
               @error('ciudad') aria-invalid="true" @enderror>
        @error('ciudad') <small>{{ $message }}</small> @enderror
    </label>
</div>