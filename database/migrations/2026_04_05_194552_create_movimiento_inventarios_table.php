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
        Schema::create('movimiento_inventarios', function (Blueprint $table) {
            $table->id();
            $table->foreignId('insumo_id')->constrained('insumos')->onDelete('cascade');
            $table->enum('tipo', ['entrada', 'salida']); 
            $table->decimal('cantidad', 10, 2); // Cuánto entró o salió
            $table->decimal('precio_compra', 10, 2)->nullable();
            $table->string('descripcion')->nullable(); // Ej. "Compra semanal" o "Venta de 3 tacos"
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('movimiento_inventarios');
    }
};
