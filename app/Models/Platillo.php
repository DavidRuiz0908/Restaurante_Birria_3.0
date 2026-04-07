<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Platillo extends Model
{
    protected $fillable = [
        'nombre', 
        'descripcion', 
        'precio', 
        'tipo_de_precio', 
        'gramos_estimados',
        'categoria_id', 
        'imagen', 
        'disponible'
    ];

    public function categoria()
    {
        return $this->belongsTo(Categoria::class);
    }
}
