<?php

namespace App\Http\Requests;

use App\Models\Pedido;
use App\Models\Producto;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PedidoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'cliente_id'  => ['required', 'exists:clientes,id'],
            'canal_venta' => ['required', Rule::in(Pedido::CANALES)],
            'descuento'   => ['nullable', 'numeric', 'min:0'],

            // Producto y cantidad (ítem del pedido)
            'producto_id' => ['required', Rule::exists('productos', 'id')->where('activo', true)],
            'cantidad'    => ['required', 'integer', 'min:1'],

            // Logística dual (Cusco local vs Encomienda nacional)
            'modalidad'          => ['required', Rule::in(['cusco_local', 'encomienda_nacional'])],
            'repartidor_id' => ['nullable', Rule::exists('users', 'id')->where('rol', 'repartidor')],
            'punto_encuentro'    => ['required_if:modalidad,cusco_local', 'nullable', 'string', 'max:150'],
            'fecha_hora_entrega' => ['required_if:modalidad,cusco_local', 'nullable', 'date', 'after:now'],
            'agencia'            => ['required_if:modalidad,encomienda_nacional', 'nullable', 'string', 'max:80'],
            'destino'            => ['required_if:modalidad,encomienda_nacional', 'nullable', 'string', 'max:100'],
        ];
    }

    public function messages(): array
    {
        return [
            'cliente_id.required'             => 'Selecciona un cliente.',
            'cliente_id.exists'               => 'El cliente seleccionado no existe.',
            'canal_venta.required'            => 'Selecciona el canal de venta.',
            'canal_venta.in'                  => 'El canal de venta no es válido.',
            'descuento.numeric'               => 'El descuento debe ser un monto numérico.',
            'descuento.min'                   => 'El descuento no puede ser negativo.',
            'producto_id.required'            => 'Selecciona un producto del catálogo.',
            'producto_id.exists'              => 'El producto no existe o está inactivo y no se puede vender.',
            'cantidad.required'               => 'Indica la cantidad solicitada.',
            'cantidad.integer'                => 'La cantidad debe ser un número entero.',
            'cantidad.min'                    => 'La cantidad mínima es 1 unidad.',
            'modalidad.required'              => 'Elige la modalidad de entrega.',
            'modalidad.in'                    => 'La modalidad de entrega no es válida.',
            'punto_encuentro.required_if'     => 'Indica el punto de encuentro para entregas en Cusco.',
            'fecha_hora_entrega.required_if'  => 'Indica la fecha y hora de entrega en Cusco.',
            'fecha_hora_entrega.after'        => 'La entrega debe programarse en una fecha y hora futura.',
            'agencia.required_if'             => 'Indica la agencia de transporte para encomienda nacional.',
            'destino.required_if'             => 'Indica la ciudad o dirección de destino nacional.',
        ];
    }

    // Validación compuesta (Bloque D): verifica stock suficiente y que el total no sea negativo
    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator) {
            if ($validator->errors()->isNotEmpty()) {
                return;
            }

            $producto = Producto::find($this->input('producto_id'));
            $cantidad = (int) $this->input('cantidad');
            $actual   = $this->route('pedido');

            // Si estamos editando, sumamos lo que ya tenía reservado este mismo pedido
            $reservadoActual = ($actual && $actual->detalles->first()?->producto_id == $producto->id)
                ? (int) $actual->detalles->first()->cantidad
                : 0;

            $stockDisponible = $producto->stock + $reservadoActual;

            if ($cantidad > $stockDisponible) {
                $validator->errors()->add('cantidad',
                    "Stock insuficiente: solo hay {$stockDisponible} unidades disponibles de {$producto->nombre}.");
            }

            $subtotal  = $producto->precio * $cantidad;
            $descuento = (float) ($this->input('descuento') ?? 0);

            if ($descuento > $subtotal) {
                $validator->errors()->add('descuento',
                    'El descuento no puede ser mayor al subtotal del pedido (S/ ' . number_format($subtotal, 2) . ').');
            }
        });
    }
}