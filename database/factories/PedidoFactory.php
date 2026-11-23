<?php

namespace Database\Factories;

use App\Models\Cliente;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class PedidoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'cliente_id' => Cliente::factory(),
            'user_id' => User::factory(),
            'canal_venta' => fake()->randomElement(['whatsapp', 'tiktok', 'web']),
            'descuento' => 0,
            'total' => 0,
            'estado' => fake()->randomElement(['pendiente', 'preparado', 'en_entrega', 'entregado']),
        ];
    }
}