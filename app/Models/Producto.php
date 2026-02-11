<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Producto extends Model
{
    // Permitimos llenar estos campos masivamente
    protected $fillable = [
        'categoria_id', 'nombre', 'stock_actual', 
        'stock_minimo', 'unidad_medida', 
        'fecha_vencimiento', 'imagen_url'
    ];

    // RELACIONES
    public function categoria(): BelongsTo
    {
        return $this->belongsTo(Categoria::class);
    }

    public function combos(): BelongsToMany
    {
        return $this->belongsToMany(Combo::class, 'combo_producto')
                    ->withPivot('cantidad_requerida');
    }

    // --- LÓGICA DEL SEMÁFORO (ACCESSORS) ---

    // Esto crea un atributo virtual 'necesita_compra'
    public function getNecesitaCompraAttribute(): bool
    {
        return $this->stock_actual <= $this->stock_minimo;
    }

    // Esto calcula los días restantes para vencer
    public function getDiasVencimientoAttribute()
    {
        if ($this->fecha_vencimiento) {
            return now()->diffInDays($this->fecha_vencimiento, false);
        }
        return null;
    }
}