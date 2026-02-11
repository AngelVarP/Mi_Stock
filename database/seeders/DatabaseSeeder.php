<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. LIMPIAR TABLAS (Para no duplicar si lo corres dos veces)
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('combo_producto')->truncate();
        DB::table('combos')->truncate();
        DB::table('productos')->truncate();
        DB::table('categorias')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        // 2. CREAR CATEGORÍAS
        // Guardamos los IDs para usarlos al crear productos
        $catVegetales = DB::table('categorias')->insertGetId(['nombre' => 'Vegetales y Verduras', 'es_perecible' => true]);
        $catFrutas = DB::table('categorias')->insertGetId(['nombre' => 'Frutas', 'es_perecible' => true]);
        $catCarnes = DB::table('categorias')->insertGetId(['nombre' => 'Carnes y Embutidos', 'es_perecible' => true]);
        $catLacteos = DB::table('categorias')->insertGetId(['nombre' => 'Lácteos y Huevos', 'es_perecible' => true]);
        $catAbarrotes = DB::table('categorias')->insertGetId(['nombre' => 'Abarrotes y Pastas', 'es_perecible' => false]);
        $catEnlatados = DB::table('categorias')->insertGetId(['nombre' => 'Enlatados y Conservas', 'es_perecible' => false]);
        $catCondimentos = DB::table('categorias')->insertGetId(['nombre' => 'Condimentos y Salsas', 'es_perecible' => false]);
        $catBebidas = DB::table('categorias')->insertGetId(['nombre' => 'Bebidas y Varios', 'es_perecible' => false]);

        // 3. INSERTAR PRODUCTOS (Tu Lista Real)
        $productos = [
            // Lácteos y Huevos
            ['categoria_id' => $catLacteos, 'nombre' => 'Huevos', 'stock_actual' => 5, 'stock_minimo' => 12, 'unidad_medida' => 'unidad'],
            ['categoria_id' => $catLacteos, 'nombre' => 'Leche en bolsa', 'stock_actual' => 1, 'stock_minimo' => 3, 'unidad_medida' => 'bolsa'],
            ['categoria_id' => $catLacteos, 'nombre' => 'Yogurt', 'stock_actual' => 1, 'stock_minimo' => 2, 'unidad_medida' => 'botella'],
            ['categoria_id' => $catLacteos, 'nombre' => 'Yogurt Griego', 'stock_actual' => 1, 'stock_minimo' => 1, 'unidad_medida' => 'bote'],

            // Carnes
            ['categoria_id' => $catCarnes, 'nombre' => 'Hot Dog', 'stock_actual' => 6, 'stock_minimo' => 6, 'unidad_medida' => 'unidad'],

            // Frutas
            ['categoria_id' => $catFrutas, 'nombre' => 'Arándanos', 'stock_actual' => 1, 'stock_minimo' => 1, 'unidad_medida' => 'caja'],
            ['categoria_id' => $catFrutas, 'nombre' => 'Sandía', 'stock_actual' => 1, 'stock_minimo' => 1, 'unidad_medida' => 'unidad'],
            ['categoria_id' => $catFrutas, 'nombre' => 'Papaya', 'stock_actual' => 1, 'stock_minimo' => 1, 'unidad_medida' => 'unidad'],
            ['categoria_id' => $catFrutas, 'nombre' => 'Limones', 'stock_actual' => 7, 'stock_minimo' => 10, 'unidad_medida' => 'unidad'],

            // Vegetales
            ['categoria_id' => $catVegetales, 'nombre' => 'Tomates', 'stock_actual' => 3, 'stock_minimo' => 5, 'unidad_medida' => 'unidad'],
            ['categoria_id' => $catVegetales, 'nombre' => 'Pepino orgánico', 'stock_actual' => 1, 'stock_minimo' => 2, 'unidad_medida' => 'unidad'],
            ['categoria_id' => $catVegetales, 'nombre' => 'Zanahorias', 'stock_actual' => 3, 'stock_minimo' => 4, 'unidad_medida' => 'unidad'],
            ['categoria_id' => $catVegetales, 'nombre' => 'Cebollas', 'stock_actual' => 5, 'stock_minimo' => 6, 'unidad_medida' => 'unidad'],
            ['categoria_id' => $catVegetales, 'nombre' => 'Papa Rosada', 'stock_actual' => 1, 'stock_minimo' => 2, 'unidad_medida' => 'kg'],
            ['categoria_id' => $catVegetales, 'nombre' => 'Papa Negra', 'stock_actual' => 1, 'stock_minimo' => 2, 'unidad_medida' => 'kg'],
            ['categoria_id' => $catVegetales, 'nombre' => 'Papa Amarilla', 'stock_actual' => 1, 'stock_minimo' => 2, 'unidad_medida' => 'kg'],
            ['categoria_id' => $catVegetales, 'nombre' => 'Papa Nativa', 'stock_actual' => 1, 'stock_minimo' => 2, 'unidad_medida' => 'kg'],
            ['categoria_id' => $catVegetales, 'nombre' => 'Ají Amarillo fresco', 'stock_actual' => 2, 'stock_minimo' => 4, 'unidad_medida' => 'unidad'],

            // Abarrotes
            ['categoria_id' => $catAbarrotes, 'nombre' => 'Lentejas', 'stock_actual' => 1, 'stock_minimo' => 2, 'unidad_medida' => 'bolsa'],
            ['categoria_id' => $catAbarrotes, 'nombre' => 'Fideo Cabello de Ángel', 'stock_actual' => 5, 'stock_minimo' => 2, 'unidad_medida' => 'bolsa'],
            ['categoria_id' => $catAbarrotes, 'nombre' => 'Fideo Codo Chico', 'stock_actual' => 2, 'stock_minimo' => 2, 'unidad_medida' => 'bolsa'],
            ['categoria_id' => $catAbarrotes, 'nombre' => 'Avena', 'stock_actual' => 1, 'stock_minimo' => 2, 'unidad_medida' => 'bolsa'],
            ['categoria_id' => $catAbarrotes, 'nombre' => 'Maíz Pop Corn', 'stock_actual' => 2, 'stock_minimo' => 2, 'unidad_medida' => 'bolsa'],
            ['categoria_id' => $catAbarrotes, 'nombre' => 'Azúcar', 'stock_actual' => 3, 'stock_minimo' => 2, 'unidad_medida' => 'bolsa'],

            // Enlatados
            ['categoria_id' => $catEnlatados, 'nombre' => 'Atún enlatado', 'stock_actual' => 5, 'stock_minimo' => 4, 'unidad_medida' => 'lata'],
            ['categoria_id' => $catEnlatados, 'nombre' => 'Leche en tarro', 'stock_actual' => 6, 'stock_minimo' => 6, 'unidad_medida' => 'lata'],
            ['categoria_id' => $catEnlatados, 'nombre' => 'Duraznos enlatados', 'stock_actual' => 2, 'stock_minimo' => 1, 'unidad_medida' => 'lata'],
            ['categoria_id' => $catEnlatados, 'nombre' => 'Leche Condensada', 'stock_actual' => 1, 'stock_minimo' => 1, 'unidad_medida' => 'lata'],

            // Condimentos
            ['categoria_id' => $catCondimentos, 'nombre' => 'Ají Amarillo Pasta', 'stock_actual' => 2, 'stock_minimo' => 1, 'unidad_medida' => 'sobre'],
            ['categoria_id' => $catCondimentos, 'nombre' => 'Ají Panca Pasta', 'stock_actual' => 2, 'stock_minimo' => 1, 'unidad_medida' => 'sobre'],
            ['categoria_id' => $catCondimentos, 'nombre' => 'Ajo Molido', 'stock_actual' => 1, 'stock_minimo' => 1, 'unidad_medida' => 'frasco'],
            ['categoria_id' => $catCondimentos, 'nombre' => 'Sillao', 'stock_actual' => 1, 'stock_minimo' => 1, 'unidad_medida' => 'botella'],
            ['categoria_id' => $catCondimentos, 'nombre' => 'Aceite', 'stock_actual' => 5, 'stock_minimo' => 2, 'unidad_medida' => 'botella'],

            // Bebidas
            ['categoria_id' => $catBebidas, 'nombre' => 'Gaseosa', 'stock_actual' => 2, 'stock_minimo' => 4, 'unidad_medida' => 'botella'],
        ];

        DB::table('productos')->insert($productos);

        // 4. CREAR EL COMBO "PIQUEO F1" (Max Verstappen) 🏎️
        $comboId = DB::table('combos')->insertGetId([
            'nombre' => 'Piqueo F1 (Verstappen)',
            'descripcion' => 'Para ver la carrera el domingo. Incluye gaseosa, pop corn y hot dogs.'
        ]);

        // Buscamos los IDs de los productos para enlazarlos
        $idGaseosa = DB::table('productos')->where('nombre', 'Gaseosa')->value('id');
        $idPopCorn = DB::table('productos')->where('nombre', 'Maíz Pop Corn')->value('id');
        $idHotDog = DB::table('productos')->where('nombre', 'Hot Dog')->value('id');

        // Insertamos los ingredientes del combo
        DB::table('combo_producto')->insert([
            ['combo_id' => $comboId, 'producto_id' => $idGaseosa, 'cantidad_requerida' => 2], // 2 Gaseosas
            ['combo_id' => $comboId, 'producto_id' => $idPopCorn, 'cantidad_requerida' => 1], // 1 Bolsa de Pop Corn
            ['combo_id' => $comboId, 'producto_id' => $idHotDog, 'cantidad_requerida' => 6],  // 6 Hot Dogs
        ]);
    }
}