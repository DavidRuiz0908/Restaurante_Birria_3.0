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
        Schema::create('insumos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre'); // Ej. "Carne de res", "Cebolla"
            $table->string('unidad_medida'); // Ej. "Kg", "Gramos", "Litros", "Piezas"
            $table->decimal('stock_actual', 10, 2)->default(0); // Cuánto hay ahorita
            $table->decimal('stock_minimo', 10, 2)->default(0); // Alerta para volver a comprar
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('insumos');
    }
};
