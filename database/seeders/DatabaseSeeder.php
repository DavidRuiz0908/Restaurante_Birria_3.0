<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Categoria;
use App\Models\Platillo;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Creamos la categoría principal (SIN descripción)
        $categoriaPostres = Categoria::create([
            'nombre' => 'Postres'
        ]);

        $categoriaBebidas = Categoria::create([
            'nombre' => 'Bebidas'
        ]);

        // 2. Agregamos los platillos al menú (SIN descripción)
        Platillo::create([
            'nombre' => 'Carlota Clásica',
            'precio' => 45.00,
            'disponible' => true,
            'categoria_id' => $categoriaPostres->id
        ]);

        Platillo::create([
            'nombre' => 'Carlota de Fresa',
            'precio' => 55.00,
            'disponible' => true,
            'categoria_id' => $categoriaPostres->id
        ]);

        Platillo::create([
            'nombre' => 'Agua Fresca del Día',
            'precio' => 20.00,
            'disponible' => true,
            'categoria_id' => $categoriaBebidas->id
        ]);
    }
}