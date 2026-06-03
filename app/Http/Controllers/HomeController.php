<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Order;
use App\Models\Cart;
use App\Models\Product;

class HomeController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index()
    {
        $user = auth()->user();

        // Obtener carrito de sesión (productos en carrito)
        $cart = session()->get('carrito', []);
        $carritoCount = array_sum(array_column($cart, 'cantidad'));

        // Pedidos realizados por el usuario (todos los estados)
        $pedidosCount = Order::where('user_id', $user->id)->count();

        // Total gastado: solo pedidos completados (pagados)
        $totalGastado = Order::where('user_id', $user->id)
                            ->where('status', 'completed')
                            ->sum('total');

        // Últimos 3 pedidos del usuario (sin importar el estado)
        $ultimosPedidos = Order::where('user_id', $user->id)
                               ->latest()
                               ->take(3)
                               ->get();

        // Productos recomendados (los 4 más recientes)
        $productosRecomendados = Product::latest()->take(4)->get();

        return view('home', compact('pedidosCount', 'totalGastado', 'carritoCount', 'ultimosPedidos', 'productosRecomendados'));
    }
}