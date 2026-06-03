<?php

namespace App\Livewire\Vendor;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\OrderItem;
use Illuminate\Support\Facades\Auth;

class ManageSales extends Component
{
    use WithPagination;

    public function render()
    {
        // Obtener los IDs de los productos del vendedor
        $productIds = Auth::user()->products()->pluck('id');

        // Obtener items de pedidos que contengan esos productos
        $sales = OrderItem::with(['order.user', 'product'])
                    ->whereIn('product_id', $productIds)
                    ->orderBy('created_at', 'desc')
                    ->paginate(10);

        // Calcular ganancias totales
        $totalEarnings = $sales->sum(function($item) {
            return $item->price * $item->quantity;
        });

        return view('livewire.vendor.manage-sales', compact('sales', 'totalEarnings'));
    }
}