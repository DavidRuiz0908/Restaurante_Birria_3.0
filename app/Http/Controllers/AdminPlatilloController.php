<?php

namespace App\Http\Controllers;

use App\Models\Platillo;
use App\Models\Categoria;
use Illuminate\Http\Request;

class AdminPlatilloController extends Controller
{
    public function index()
    {
        $platillos = Platillo::with('categoria')->get();
        return view('cocina.platillos.index', compact('platillos'));
    }

    public function create()
    {
        $categorias = Categoria::all();
        return view('cocina.platillos.create', compact('categorias'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'tipo_de_precio' => 'required|in:fijo,abierto',
            'precio' => 'nullable|numeric|min:0',
            'gramos_estimados' => 'nullable|numeric|min:0',
            'descripcion' => 'nullable|string'
        ]);

        Platillo::create([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio ?? 0, 
            'tipo_de_precio' => $request->tipo_de_precio,
            'gramos_estimados' => $request->gramos_estimados ?? 0,
            'categoria_id' => $request->categoria_id,
            'disponible' => true
        ]);

        return redirect()->route('platillos.index')->with('success', '¡Platillo agregado al menú con éxito!');
    }
    
    public function destroy(Platillo $platillo)
    {
        
        $platillo->delete();
        return redirect()->route('platillos.index')->with('success', 'Platillo eliminado correctamente.');   
    }

    public function edit($id)
    {
        $platillo = \App\Models\Platillo::findOrFail($id);
        $categorias = \App\Models\Categoria::all(); // Necesitamos las categorías para el select
        return view('cocina.platillos.edit', compact('platillo', 'categorias'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            'categoria_id' => 'required|exists:categorias,id',
            'tipo_de_precio' => 'required|in:fijo,abierto',
            'precio' => 'nullable|numeric|min:0',
            'gramos_estimados' => 'nullable|numeric|min:0',
            'descripcion' => 'nullable|string'
        ]);

        $platillo = \App\Models\Platillo::findOrFail($id);
        
        $platillo->update([
            'nombre' => $request->nombre,
            'descripcion' => $request->descripcion,
            'precio' => $request->precio ?? 0, 
            'tipo_de_precio' => $request->tipo_de_precio,
            'gramos_estimados' => $request->gramos_estimados ?? 0,
            'categoria_id' => $request->categoria_id,
        ]);

        return redirect()->route('platillos.index')->with('success', '¡Platillo modificado con éxito!');
    }
}
