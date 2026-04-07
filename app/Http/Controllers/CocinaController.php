<?php

namespace App\Http\Controllers;
use App\Models\Pedido;
use App\Models\Insumo;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;

class CocinaController extends Controller
{
    public function index()
    {
        // Traemos los pedidos 'pendientes' junto con sus ítems y los datos del platillo
        // Usamos latest() para que el más nuevo salga al principio
        $pedidos = Pedido::with('items.platillo')
                         ->where('estado', 'pendiente')
                         ->latest()
                         ->get();

        return view('cocina.index', compact('pedidos'));
    }

    public function completar($id)
    {
        // 1. Buscamos el pedido con todos sus platillos
        $pedido = Pedido::with('items.platillo')->findOrFail($id);

        // 2. Buscamos el insumo de la Carne (Asumimos que la palabra "Carne" está en el nombre)
        $insumoCarne = Insumo::where('nombre', 'LIKE', '%Carne%')->first();

        // Si encontramos la carne registrada en el inventario, hacemos las matemáticas
        if ($insumoCarne) {
            $totalGramosADescontar = 0;

            // Sumamos los gramos de todos los platos de esta comanda
            foreach ($pedido->items as $item) {
                $gramosPorPlato = $item->platillo->gramos_estimados ?? 0;
                $totalGramosADescontar += ($gramosPorPlato * $item->cantidad);
            }

            // Si el pedido tenía platillos que llevan carne...
            if ($totalGramosADescontar > 0) {
                $cantidadADescontar = $totalGramosADescontar;

                // CONVERSIÓN VITAL: Si el insumo está en "Kg", dividimos los gramos entre 1000
                if (strtolower($insumoCarne->unidad_medida) == 'kg' || strtolower($insumoCarne->unidad_medida) == 'kilogramos') {
                    $cantidadADescontar = $totalGramosADescontar / 1000;
                }

                // Registramos la salida en la bitácora
                MovimientoInventario::create([
                    'insumo_id' => $insumoCarne->id,
                    'tipo' => 'salida',
                    'cantidad' => $cantidadADescontar,
                    'descripcion' => 'Venta de platillos - Pedido #' . $pedido->id
                ]);

                // Actualizamos el stock
                $insumoCarne->stock_actual -= $cantidadADescontar;
                $insumoCarne->save();
            }
        }

        // 3. Finalmente, marcamos el pedido como completado (ajusta esto si tu columna se llama diferente)
        $pedido->estado = 'listo'; 
        $pedido->save();

        return redirect()->back()->with('success', '¡Comanda lista y carne descontada del inventario!');
    }
}
