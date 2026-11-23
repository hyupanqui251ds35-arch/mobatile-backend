<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
{
    Schema::create('despachos', function (Blueprint $table) {
        $table->id();
        $table->foreignId('pedido_id')->unique()->constrained('pedidos')->cascadeOnDelete();
        $table->foreignId('repartidor_id')->nullable()->constrained('users')->nullOnDelete();
        $table->enum('modalidad', ['punto_encuentro', 'encomienda']);
        $table->string('punto_encuentro', 150)->nullable();
        $table->dateTime('fecha_hora_entrega')->nullable();
        $table->string('agencia', 80)->nullable();
        $table->string('destino', 100)->nullable();
        $table->string('codigo_seguimiento', 50)->nullable();
        $table->enum('estado_envio', ['por_despachar', 'en_ruta', 'entregado'])
              ->default('por_despachar');
        $table->timestamps();

        $table->index(['modalidad', 'estado_envio']);
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('despachos');
    }
};
