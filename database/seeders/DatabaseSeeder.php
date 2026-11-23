<?php

namespace Database\Seeders;

use App\Models\Cliente;
use App\Models\Despacho;
use App\Models\DetallePedido;
use App\Models\Pedido;
use App\Models\Producto;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Equipo operativo de MoBatile (3 integrantes)
        $admin = User::factory()->administrador()->create([
            'name' => 'Camila Quispe (Fundadora)',
            'email' => 'admin@mobatile.com',
            'password' => Hash::make('password'),
        ]);

        $ventas = User::factory()->create([
            'name' => 'Valeria Condori (Ventas)',
            'email' => 'ventas@mobatile.com',
            'password' => Hash::make('password'),
            'rol' => 'ventas',
        ]);

        $repartidor = User::factory()->repartidor()->create([
            'name' => 'Diego Huamán (Despachos)',
            'email' => 'reparto@mobatile.com',
            'password' => Hash::make('password'),
        ]);

        // 2. Catálogo real de MoBatile (Yanatile - Cusco)
        $catalogo = [
            ['codigo' => 'CAF-GEI-250', 'nombre' => 'Café VIP Especialidad Geisha', 'categoria' => 'cafe', 'presentacion' => '250g', 'precio' => 45.00, 'stock' => 25, 'activo' => true],
            ['codigo' => 'CAF-TYP-250', 'nombre' => 'Café Especialidad Variedad Typica', 'categoria' => 'cafe', 'presentacion' => '250g', 'precio' => 35.00, 'stock' => 40, 'activo' => true],
            ['codigo' => 'CAF-BLE-500', 'nombre' => 'Blend Yanatile (Typica, Geisha, Borbón)', 'categoria' => 'cafe', 'presentacion' => '500g', 'precio' => 60.00, 'stock' => 30, 'activo' => true],
            ['codigo' => 'CAC-PAS-500', 'nombre' => 'Pasta Pura de Cacao Artesanal', 'categoria' => 'cacao', 'presentacion' => '500g', 'precio' => 28.00, 'stock' => 50, 'activo' => true],
            ['codigo' => 'CAC-POL-250', 'nombre' => 'Cacao en Polvo Instantáneo Yanatile', 'categoria' => 'cacao', 'presentacion' => '250g', 'precio' => 18.00, 'stock' => 35, 'activo' => true],
            ['codigo' => 'PCK-VIP-001', 'nombre' => 'Pack 1: Pasta Pura de Cacao + Café Artesanal', 'categoria' => 'pack', 'presentacion' => 'Pack Combo', 'precio' => 30.00, 'stock' => 20, 'activo' => true],
            ['codigo' => 'CAF-GEI-1KG', 'nombre' => 'Café VIP Geisha Edición Limitada (Agotado)', 'categoria' => 'cafe', 'presentacion' => '1kg', 'precio' => 165.00, 'stock' => 0, 'activo' => false],
        ];

        $productosActivos = collect();
        foreach ($catalogo as $item) {
            $prod = Producto::create($item);
            if ($prod->activo) {
                $productosActivos->push($prod);
            }
        }

        // 3. Clientes y pedidos multicanal con logística dual
        $clientes = Cliente::factory(12)->create();

        foreach ($clientes as $cliente) {
            $pedido = Pedido::factory()->create([
                'cliente_id' => $cliente->id,
                'user_id' => fake()->randomElement([$admin->id, $ventas->id]),
                'descuento' => fake()->randomElement([0, 0, 3.00, 5.00]),
            ]);

            // Agregar 2 productos distintos al pedido
            $seleccion = $productosActivos->random(2);
            $sumaSubtotales = 0;

            foreach ($seleccion as $producto) {
                $cantidad = rand(1, 3);
                $subtotal = $cantidad * $producto->precio;
                $sumaSubtotales += $subtotal;

                DetallePedido::create([
                    'pedido_id' => $pedido->id,
                    'producto_id' => $producto->id,
                    'cantidad' => $cantidad,
                    'precio_unitario' => $producto->precio,
                    'subtotal' => $subtotal,
                ]);
            }

            $pedido->update([
                'total' => max(0, $sumaSubtotales - $pedido->descuento),
            ]);

            // Logística dual: Cusco = punto de encuentro | Otras ciudades = encomienda
            if ($cliente->ciudad === 'Cusco') {
                Despacho::factory()->create([
                    'pedido_id' => $pedido->id,
                    'repartidor_id' => fake()->randomElement([$repartidor->id, $ventas->id]),
                ]);
            } else {
                Despacho::factory()->encomienda($cliente->ciudad)->create([
                    'pedido_id' => $pedido->id,
                ]);
            }
        }
    }
}
