<?php

namespace App\Http\Controllers;
use App\Models\Categoria;
use App\Models\Platillo;
use Illuminate\Http\Request;
use App\Models\Pedido;
use App\Models\PedidoItem;

class MenuController extends Controller
{
    public function index()
    {
        $categorias = Categoria::with('platillos')->get();
        return view('menu.index', compact('categorias'));
    }

    public function agregarAlCarrito(Request $request, $id)
    {
        $platillo = Platillo::findOrFail($id);
        $carrito = session()->get('carrito', []);

        $precioFinal = $platillo->precio;

        if ($platillo->tipo_de_precio == 'abierto') {
            $request->validate([
                'precio_personalizado' => 'required|numeric|min:1'
            ]);
            $precioFinal = $request->precio_personalizado;
        }

        $cartKey = $platillo->tipo_de_precio == 'abierto' ? $id . '_' . $precioFinal : $id;

        if(isset($carrito[$cartKey])) {
            $carrito[$cartKey]['cantidad']++;
        } else {
            $carrito[$cartKey] = [
                "nombre" => $platillo->nombre,
                "cantidad" => 1,
                "precio" => $precioFinal,
                "platillo_id" => $platillo->id 
            ];
        }

        session()->put('carrito', $carrito);

        return redirect()->back()->with('success', '¡Agregado: ' . $platillo->nombre . '!');
    }

    public function verCarrito()
    {
        $carrito = session()->get('carrito', []);
        return view('menu.carrito', compact('carrito'));
    }

    public function confirmarPedido()
    {
        $carrito = session()->get('carrito', []);

        if(count($carrito) == 0) {
            return redirect('/menu');
        }

        $total = 0;
        foreach($carrito as $item) {
            $total += $item['precio'] * $item['cantidad'];
        }

        $pedido = Pedido::create([
            'mesa' => 'Mesa 1',
            'estado' => 'pendiente',
            'total' => $total
        ]);

        foreach($carrito as $key => $item) {
            PedidoItem::create([
                'pedido_id' => $pedido->id,
                'platillo_id' => $item['platillo_id'], 
                'cantidad' => $item['cantidad'],
                'subtotal' => $item['precio'] * $item['cantidad']
            ]);
        }

        session()->forget('carrito');

        return redirect('/menu')->with('success', '¡Pedido #' . $pedido->id . ' enviado a cocina exitosamente!');
    }
}
