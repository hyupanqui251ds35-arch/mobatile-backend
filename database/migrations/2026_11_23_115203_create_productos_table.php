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
    Schema::create('productos', function (Blueprint $table) {
        $table->id();
        $table->string('codigo', 20)->unique();
        $table->string('nombre', 120);
        $table->enum('categoria', ['cafe', 'cacao', 'pack']);
        $table->string('presentacion', 60);
        $table->decimal('precio', 8, 2);
        $table->unsignedInteger('stock')->default(0); // PostgreSQL crea CHECK (stock >= 0)
        $table->boolean('activo')->default(true);
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('productos');
    }
};
