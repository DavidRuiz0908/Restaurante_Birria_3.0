<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Insumo extends Model
{
    protected $fillable = [
        'nombre', 
        'unidad_medida', 
        'stock_actual', 
        'stock_minimo'
    ];

    // Relación: Un insumo tiene muchos movimientos
    public function movimientos()
    {
        return $this->hasMany(MovimientoInventario::class);
    }
}
