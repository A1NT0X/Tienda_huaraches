<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CarritoController extends Controller
{
    public function agregar(Request $request, $id)
    {
        // 🔒 Si no está autenticado, rechazar
        if (!Auth::check()) {
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Debes iniciar sesión para agregar o comprar productos.'], 401);
            }
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para agregar o comprar productos.');
        }

        $producto = Product::findOrFail($id);
        $cantidad = $request->input('cantidad', 1);

        if ($cantidad > $producto->stock) {
            return response()->json(['success' => false, 'message' => 'No hay suficiente stock'], 400);
        }

        $carrito = session()->get('carrito', []);

        if (isset($carrito[$id])) {
            $nuevaCantidad = $carrito[$id]['cantidad'] + $cantidad;
            if ($nuevaCantidad > $producto->stock) {
                return response()->json(['success' => false, 'message' => 'Stock insuficiente'], 400);
            }
            $carrito[$id]['cantidad'] = $nuevaCantidad;
        } else {
            $carrito[$id] = [
                'id' => $producto->id,
                'name' => $producto->name,
                'price' => $producto->price,
                'image' => $producto->image,
                'cantidad' => $cantidad
            ];
        }

        session()->put('carrito', $carrito);
        $total_items = array_sum(array_column($carrito, 'cantidad'));

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success' => true,
                'total_items' => $total_items,
                'message' => 'Producto agregado'
            ]);
        }

        return redirect()->back()->with('success', 'Producto agregado al carrito.');
    }

    public function ver()
    {
        // Si no está autenticado, mostrar carrito vacío con mensaje (opcional)
        if (!Auth::check()) {
            return view('carrito-vacio'); // Asegúrate de tener esta vista o crea una simple
        }
        $carrito = session()->get('carrito', []);
        return view('carrito', compact('carrito'));
    }

    public function eliminar($id)
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión.');
        }
        $carrito = session()->get('carrito', []);
        if (isset($carrito[$id])) {
            unset($carrito[$id]);
            session()->put('carrito', $carrito);
        }
        return redirect()->back()->with('success', 'Producto eliminado del carrito.');
    }

    public function vaciar()
    {
        if (!Auth::check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión.');
        }
        session()->forget('carrito');
        return redirect()->route('carrito')->with('success', 'Carrito vaciado.');
    }
}