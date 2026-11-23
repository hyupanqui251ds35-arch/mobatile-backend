<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class ProductoFactory extends Factory
{
    public function definition(): array
    {
        return [
            'codigo' => 'MOB-' . fake()->unique()->numerify('###'),
            'nombre' => 'Café Artesanal Yanatile ' . fake()->word(),
            'categoria' => fake()->randomElement(['cafe', 'cacao', 'pack']),
            'presentacion' => fake()->randomElement(['250g', '500g', '1kg']),
            'precio' => fake()->randomFloat(2, 15, 120),
            'stock' => fake()->numberBetween(10, 60),
            'activo' => true,
        ];
    }
}
