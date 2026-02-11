<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Combo extends Model
{
    protected $fillable = ['nombre', 'descripcion', 'tipo']; // Agregamos 'tipo'

    public function productos(): BelongsToMany
    {
        return $this->belongsToMany(Producto::class, 'combo_producto')
                    ->withPivot('cantidad_requerida');
    }

    // --- LÓGICA DEL SEMÁFORO 🚦 ---
    
    // Devuelve: 'green', 'orange', 'red'
    public function getSemaforoAttribute(): string
    {
        $faltantes = $this->ingredientes_faltantes_count;

        if ($faltantes === 0) return 'green';  // Tienes todo
        if ($faltantes <= 2) return 'orange';  // Faltan poquitas cosas
        return 'red';                          // Falta mucho
    }

    // Cuenta cuántos ingredientes te faltan
    public function getIngredientesFaltantesCountAttribute(): int
    {
        $faltantes = 0;
        foreach ($this->productos as $producto) {
            if ($producto->stock_actual < $producto->pivot->cantidad_requerida) {
                $faltantes++;
            }
        }
        return $faltantes;
    }
}