<div class="grid">
    <label>Código SKU
        <input name="codigo" maxlength="20" value="{{ old('codigo', $producto->codigo) }}"
               placeholder="Ej. CAF-GEI-250"
               @error('codigo') aria-invalid="true" @enderror>
        @error('codigo') <small>{{ $message }}</small> @enderror
    </label>

    <label>Categoría
        <select name="categoria" @error('categoria') aria-invalid="true" @enderror>
            <option value="">Seleccione...</option>
            @foreach (\App\Models\Producto::CATEGORIAS as $clave => $etiqueta)
                <option value="{{ $clave }}" @selected(old('categoria', $producto->categoria) === $clave)>
                    {{ $etiqueta }}
                </option>
            @endforeach
        </select>
        @error('categoria') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Nombre del producto
        <input name="nombre" value="{{ old('nombre', $producto->nombre) }}"
               @error('nombre') aria-invalid="true" @enderror>
        @error('nombre') <small>{{ $message }}</small> @enderror
    </label>

    <label>Presentación
        <input name="presentacion" value="{{ old('presentacion', $producto->presentacion) }}"
               placeholder="Ej. 250g, 500g, Pack Combo"
               @error('presentacion') aria-invalid="true" @enderror>
        @error('presentacion') <small>{{ $message }}</small> @enderror
    </label>
</div>

<div class="grid">
    <label>Precio (S/)
        <input type="number" step="0.01" name="precio" value="{{ old('precio', $producto->precio) }}"
               @error('precio') aria-invalid="true" @enderror>
        @error('precio') <small>{{ $message }}</small> @enderror
    </label>

    <label>Stock disponible
        <input type="number" name="stock" value="{{ old('stock', $producto->stock ?? 0) }}"
               @error('stock') aria-invalid="true" @enderror>
        @error('stock') <small>{{ $message }}</small> @enderror
    </label>
</div>