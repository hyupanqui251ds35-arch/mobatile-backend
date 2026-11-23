<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ClienteFactory extends Factory
{
    public function definition(): array
    {
        return [
            'dni' => fake()->unique()->numerify('########'),
            'nombres' => fake()->name(),
            'telefono' => fake()->numerify('9########'),
            'ciudad' => fake()->randomElement(['Cusco', 'Cusco', 'Lima', 'Arequipa', 'Puno', 'Abancay']),
        ];
    }
}
