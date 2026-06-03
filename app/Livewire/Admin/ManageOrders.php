<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use Livewire\WithPagination;
use App\Models\Order;

class ManageOrders extends Component
{
    use WithPagination;
    public $statusFilter = '';

    public function updateStatus($orderId, $status)
    {
        $order = Order::findOrFail($orderId);
        $order->status = $status;
        $order->save();
        session()->flash('message', 'Estado actualizado.');
    }

    public function render()
    {
        $orders = Order::with('user', 'items.product.user')
                    ->when($this->statusFilter, fn($q) => $q->where('status', $this->statusFilter))
                    ->latest()
                    ->paginate(10);
        return view('livewire.admin.manage-orders', compact('orders'));
    }
}