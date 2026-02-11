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
        // 1. Categorías
        Schema::create('categorias', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->boolean('es_perecible')->default(false);
            $table->timestamps();
        });

        // 2. Productos
        Schema::create('productos', function (Blueprint $table) {
            $table->id();
            // Clave foránea correcta
            $table->foreignId('categoria_id')->constrained('categorias')->onDelete('cascade');
            $table->string('nombre');
            $table->decimal('stock_actual', 8, 2)->default(0);
            $table->decimal('stock_minimo', 8, 2)->default(1);
            $table->string('unidad_medida')->default('unidad');
            $table->date('fecha_vencimiento')->nullable();
            $table->string('imagen_url')->nullable();
            $table->timestamps();
        });

        // 3. Combos
        Schema::create('combos', function (Blueprint $table) {
            $table->id();
            $table->string('nombre');
            $table->text('descripcion')->nullable();
            $table->timestamps();
        });

        // 4. Tabla Pivote
        Schema::create('combo_producto', function (Blueprint $table) {
            $table->id();
            $table->foreignId('combo_id')->constrained('combos')->onDelete('cascade');
            $table->foreignId('producto_id')->constrained('productos')->onDelete('cascade');
            $table->decimal('cantidad_requerida', 8, 2);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Borramos en orden inverso para evitar errores de claves foráneas
        Schema::dropIfExists('combo_producto');
        Schema::dropIfExists('combos');
        Schema::dropIfExists('productos');
        Schema::dropIfExists('categorias');
    }
};