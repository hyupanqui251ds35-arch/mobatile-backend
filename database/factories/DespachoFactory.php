<?php

namespace Database\Factories;

use App\Models\Pedido;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class DespachoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'pedido_id' => Pedido::factory(),
            'repartidor_id' => User::factory()->repartidor(),
            'modalidad' => 'punto_encuentro',
            'punto_encuentro' => fake()->randomElement([
                'Plaza Regocijo - Cusco',
                'Real Plaza Cusco - Patio de Comidas',
                'Plazoleta Espinar - Cusco',
                'Óvalo Pachacútec - Wanchaq',
            ]),
            'fecha_hora_entrega' => now()->addDays(rand(1, 3)),
            'agencia' => null,
            'destino' => null,
            'codigo_seguimiento' => null,
            'estado_envio' => 'por_despachar',
        ];
    }

    public function encomienda(string $destino = 'Lima'): static
    {
        return $this->state(fn (array $attributes) => [
            'repartidor_id' => null,
            'modalidad' => 'encomienda',
            'punto_encuentro' => null,
            'fecha_hora_entrega' => null,
            'agencia' => fake()->randomElement(['Shalom', 'Olva Courier', 'Marvisur']),
            'destino' => $destino,
            'codigo_seguimiento' => 'GUIA-' . fake()->numerify('######'),
        ]);
    }
}
