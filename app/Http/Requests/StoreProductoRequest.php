<?php

namespace App\Http\Requests;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use App\Models\Producto;
use Illuminate\Validation\Rule;

class StoreProductoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'codigo'       => ['required', 'string', 'max:20', 'unique:productos,codigo'],
            'nombre'       => ['required', 'string', 'max:120'],
            'categoria'    => ['required', Rule::in(array_keys(Producto::CATEGORIAS))],
            'presentacion' => ['required', 'string', 'max:60'],
            'precio'       => ['required', 'numeric', 'min:0.10'],
            'stock'        => ['required', 'integer', 'min:0'],
        ];
    }

    public function messages(): array
    {
        return [
            'required'       => 'El campo :attribute es obligatorio.',
            'max'            => 'El campo :attribute admite hasta :max caracteres.',
            'codigo.unique'  => 'Este código SKU ya está registrado.',
            'categoria.in'   => 'Seleccione una categoría válida de la lista.',
            'precio.numeric' => 'El precio debe ser un valor numérico.',
            'precio.min'     => 'El precio debe ser mayor a cero.',
            'stock.integer'  => 'El stock debe ser un número entero.',
            'stock.min'      => 'El stock no puede ser negativo (RN03).',
        ];
    }

    public function attributes(): array
    {
        return [
            'codigo'       => 'código SKU',
            'nombre'       => 'nombre del producto',
            'categoria'    => 'categoría',
            'presentacion' => 'presentación',
            'precio'       => 'precio',
            'stock'        => 'stock inicial',
        ];
    }
}
