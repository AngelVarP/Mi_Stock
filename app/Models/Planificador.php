<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Planificador extends Model
{
    protected $table = 'planificador';
    protected $fillable = ['dia', 'combo_id'];

    public function combo()
    {
        return $this->belongsTo(Combo::class);
    }
}