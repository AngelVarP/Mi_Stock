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
        // 1. Agregamos 'tipo' a los Combos (para diferenciar Almuerzo de Snack)
        Schema::table('combos', function (Blueprint $table) {
            $table->string('tipo')->default('snack'); // 'almuerzo', 'desayuno', 'snack'
        });

        // 2. Tabla para guardar la semana
        Schema::create('planificador', function (Blueprint $table) {
            $table->id();
            $table->string('dia'); // 'Lunes', 'Martes', etc.
            $table->foreignId('combo_id')->constrained('combos')->onDelete('cascade');
            $table->timestamps();
        });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
