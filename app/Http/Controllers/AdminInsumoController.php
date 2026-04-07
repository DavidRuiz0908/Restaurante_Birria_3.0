<?php

namespace App\Http\Controllers;

use App\Models\Insumo;
use App\Models\MovimientoInventario;
use Illuminate\Http\Request;

class AdminInsumoController extends Controller
{
    public function index()
    {
        $insumos = Insumo::all();
        return view('cocina.insumos.index', compact('insumos'));
    }

    public function create()
    {
        return view('cocina.insumos.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'unidad_medida' => 'required|string',
            'stock_minimo' => 'required|numeric|min:0',
            'stock_inicial' => 'nullable|numeric|min:0',
            'precio_inicial' => 'nullable|numeric|min:0'
        ]);

        $insumo = Insumo::create([
            'nombre' => $request->nombre,
            'unidad_medida' => $request->unidad_medida,
            'stock_minimo' => $request->stock_minimo,
            'stock_actual' => 0
        ]);

        if ($request->stock_inicial > 0) {
            MovimientoInventario::create([
                'insumo_id' => $insumo->id,
                'tipo' => 'entrada',
                'cantidad' => $request->stock_inicial,
                'precio_compra' => $request->precio_inicial ?? 0, 
                'descripcion' => 'Inventario inicial al registrar el insumo'
            ]);

            $insumo->stock_actual = $request->stock_inicial;
            $insumo->save();
        }

        return redirect()->route('insumos.index')->with('success', '¡Insumo registrado correctamente!');
    }

    // --- FUNCIONES NUEVAS PARA COMPRAS ---

    public function comprar()
    {
        $insumos = Insumo::all();
        return view('cocina.insumos.compra', compact('insumos'));
    }

    public function guardarCompra(Request $request)
    {
        $request->validate([
            'insumo_id' => 'required|exists:insumos,id',
            'cantidad' => 'required|numeric|min:0.01',
            'precio_compra' => 'required|numeric|min:0'
        ]);

        MovimientoInventario::create([
            'insumo_id' => $request->insumo_id,
            'tipo' => 'entrada',
            'cantidad' => $request->cantidad,
            'precio_compra' => $request->precio_compra,
            'descripcion' => 'Compra de reabastecimiento'
        ]);

        $insumo = Insumo::findOrFail($request->insumo_id);
        $insumo->stock_actual += $request->cantidad;
        $insumo->save();

        return redirect()->route('insumos.index')->with('success', '¡Compra registrada! El stock se ha actualizado.');
    }

    public function resetStock($id)
    {
        $insumo = Insumo::findOrFail($id);
        $insumo->stock_actual = 0;
        $insumo->save();

        // Opcional: Podríamos registrar esto como una "salida por ajuste" en el historial, 
        // pero para no ensuciar los gastos, solo cambiamos el número directamente.

        return redirect()->back()->with('success', "¡Stock de {$insumo->nombre} limpiado a 0!");
    }

    // --- FUNCIONES PARA EDITAR Y ELIMINAR ---

    public function edit($id)
    {
        $insumo = Insumo::findOrFail($id);
        return view('cocina.insumos.edit', compact('insumo'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'unidad_medida' => 'required|string',
            'stock_minimo' => 'required|numeric|min:0'
        ]);

        $insumo = Insumo::findOrFail($id);
        $insumo->update([
            'nombre' => $request->nombre,
            'unidad_medida' => $request->unidad_medida,
            'stock_minimo' => $request->stock_minimo
        ]);

        return redirect()->route('insumos.index')->with('success', '¡Insumo actualizado correctamente!');
    }

    public function destroy($id)
    {
        $insumo = Insumo::findOrFail($id);
        $insumo->delete();

        return redirect()->route('insumos.index')->with('success', '¡Insumo eliminado por completo!');
    }
}
