@php
    $detalleActual  = $pedido->detalles->first();
    $despachoActual = $pedido->despacho;
@endphp

<div class="grid">
    <label>Cliente
        <select name="cliente_id" @error('cliente_id') aria-invalid="true" @enderror>
            <option value="">Selecciona un cliente…</option>
            @foreach ($clientes as $c)
                <option value="{{ $c->id }}" @selected(old('cliente_id', $pedido->cliente_id) == $c->id)>
                    {{ $c->nombres }} · DNI {{ $c->dni }}
                </option>
            @endforeach
        </select>
        @error('cliente_id') <small>{{ $message }}</small> @enderror
    </label>

    <label>Canal de venta
        <select name="canal_venta" @error('canal_venta') aria-invalid="true" @enderror>
            @foreach ($canales as $canal)
                <option value="{{ $canal }}" @selected(old('canal_venta', $pedido->canal_venta) === $canal)>
                    {{ ucfirst($canal) }}
                </option>
            @endforeach
        </select>
        @error('canal_venta') <small>{{ $message }}</small> @enderror
    </label>
</div>

<fieldset>
    <legend><strong>Detalle del producto</strong></legend>
    <div class="grid">
        <label>Producto (Café / Cacao activo)
            <select name="producto_id" @error('producto_id') aria-invalid="true" @enderror>
                <option value="">Selecciona producto…</option>
                @foreach ($productos as $prod)
                    <option value="{{ $prod->id }}"
                        @selected(old('producto_id', $detalleActual?->producto_id) == $prod->id)>
                        {{ $prod->sku }} — {{ $prod->nombre }} (S/ {{ number_format($prod->precio, 2) }} · Stock: {{ $prod->stock }})
                    </option>
                @endforeach
            </select>
            @error('producto_id') <small>{{ $message }}</small> @enderror
        </label>

        <label>Cantidad
            <input type="number" name="cantidad" min="1"
                   value="{{ old('cantidad', $detalleActual?->cantidad ?? 1) }}"
                   @error('cantidad') aria-invalid="true" @enderror>
            @error('cantidad') <small>{{ $message }}</small> @enderror
        </label>

        <label>Descuento (S/)
            <input type="number" step="0.01" min="0" name="descuento"
                   value="{{ old('descuento', $pedido->descuento ?? 0) }}"
                   @error('descuento') aria-invalid="true" @enderror>
            @error('descuento') <small>{{ $message }}</small> @enderror
        </label>
    </div>
</fieldset>

<fieldset>
    <legend><strong>Logística de entrega (Dual)</strong></legend>
    <div class="grid">
        <label>Modalidad de entrega
            <select name="modalidad" @error('modalidad') aria-invalid="true" @enderror>
                <option value="cusco_local" @selected(old('modalidad', $despachoActual?->modalidad ?? 'cusco_local') === 'cusco_local')>
                    Entrega Local en Cusco (Punto de encuentro)
                </option>
                <option value="encomienda_nacional" @selected(old('modalidad', $despachoActual?->modalidad) === 'encomienda_nacional')>
                    Encomienda Nacional (Agencia)
                </option>
            </select>
            @error('modalidad') <small>{{ $message }}</small> @enderror
        </label>

        <label>Repartidor asignado (opcional)
            <select name="repartidor_id" @error('repartidor_id') aria-invalid="true" @enderror>
                <option value="">Sin asignar aún</option>
                @foreach ($repartidores as $rep)
                    <option value="{{ $rep->id }}"
                        @selected(old('repartidor_id', $despachoActual?->repartidor_id) == $rep->id)>
                        {{ $rep->name }}
                    </option>
                @endforeach
            </select>
            @error('repartidor_id') <small>{{ $message }}</small> @enderror
        </label>
    </div>

    <div class="grid">
        <label>Punto de encuentro (si es Cusco Local)
            <input type="text" name="punto_encuentro" placeholder="Ej. Plaza Tupac Amaru / Av. El Sol"
                   value="{{ old('punto_encuentro', $despachoActual?->punto_encuentro) }}"
                   @error('punto_encuentro') aria-invalid="true" @enderror>
            @error('punto_encuentro') <small>{{ $message }}</small> @enderror
        </label>

        <label>Fecha y hora de entrega (si es Cusco Local)
            <input type="datetime-local" name="fecha_hora_entrega"
                   value="{{ old('fecha_hora_entrega', $despachoActual?->fecha_hora_entrega?->format('Y-m-d\TH:i')) }}"
                   @error('fecha_hora_entrega') aria-invalid="true" @enderror>
            @error('fecha_hora_entrega') <small>{{ $message }}</small> @enderror
        </label>
    </div>

    <div class="grid">
        <label>Agencia de transporte (si es Nacional)
            <input type="text" name="agencia" placeholder="Ej. Shalom / Marvisur / Olva"
                   value="{{ old('agencia', $despachoActual?->agencia) }}"
                   @error('agencia') aria-invalid="true" @enderror>
            @error('agencia') <small>{{ $message }}</small> @enderror
        </label>

        <label>Ciudad / Destino (si es Nacional)
            <input type="text" name="destino" placeholder="Ej. Lima - Miraflores / Arequipa"
                   value="{{ old('destino', $despachoActual?->destino) }}"
                   @error('destino') aria-invalid="true" @enderror>
            @error('destino') <small>{{ $message }}</small> @enderror
        </label>
    </div>
</fieldset>