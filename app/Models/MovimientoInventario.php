<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class MovimientoInventario extends Model
{
    // Cuidado aquí: Laravel a veces pluraliza raro en español, 
    // le decimos explícitamente cómo se llama la tabla en la BD
    protected $table = 'movimiento_inventarios';

    protected $fillable = [
        'insumo_id', 
        'tipo', 
        'cantidad', 
        'precio_compra',
        'descripcion'
    ];

    // Relación Inversa: Un movimiento pertenece a un insumo
    public function insumo()
    {
        return $this->belongsTo(Insumo::class);
    }
}
