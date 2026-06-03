<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;

class PedidoController extends Controller
{
    public function index()
    {
        $pedidos = Order::where('user_id', auth()->id())->orderBy('created_at', 'desc')->paginate(10);
        return view('pedidos', compact('pedidos'));
    }

    public function show($id)
    {
        $pedido = Order::findOrFail($id);

        // Si es administrador, puede ver cualquier pedido
        if (auth()->user()->hasRole('admin')) {
            return view('pedido-show', compact('pedido'));
        }

        // Si no es admin, solo puede ver sus propios pedidos
        if ($pedido->user_id != auth()->id()) {
            abort(403, 'No tienes permiso para ver este pedido.');
        }

        return view('pedido-show', compact('pedido'));
    }
}