<div>
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <h3 class="text-xl font-semibold mb-4">Pedidos</h3>
        @if(session()->has('message'))
            <div class="bg-green-100 p-2 rounded mb-4">{{ session('message') }}</div>
        @endif
        <select wire:model.live="statusFilter" class="border rounded px-3 py-1 mb-4">
            <option value="">Todos los estados</option>
            <option value="pending">Pendiente</option>
            <option value="processing">Procesando</option>
            <option value="completed">Completado</option>
            <option value="cancelled">Cancelado</option>
        </select>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead>
                    <tr class="border-b">
                        <th>ID</th><th>Comprador</th><th>Total</th><th>Estado</th><th>Vendedor(es)</th><th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($orders as $order)
                    <tr class="border-b">
                        <td class="py-2">#{{ $order->id }}</td>
                        <td>{{ $order->user->name }}</td>
                        <td>${{ number_format($order->total, 2) }}</td>
                        <td>
                            <select wire:change="updateStatus({{ $order->id }}, $event.target.value)" class="border rounded text-sm">
                                <option value="pending" {{ $order->status == 'pending' ? 'selected' : '' }}>Pendiente</option>
                                <option value="processing" {{ $order->status == 'processing' ? 'selected' : '' }}>Procesando</option>
                                <option value="completed" {{ $order->status == 'completed' ? 'selected' : '' }}>Completado</option>
                                <option value="cancelled" {{ $order->status == 'cancelled' ? 'selected' : '' }}>Cancelado</option>
                            </select>
                        </td>
                        <td>
                            @php $vendedores = $order->items->map(fn($item) => $item->product->user->name)->unique()->implode(', '); @endphp
                            {{ $vendedores ?: 'N/A' }}
                        </td>
                        <td>
                            <a href="{{ route('pedidos.show', $order->id) }}" class="text-blue-600 text-sm hover:underline">Ver detalle</a>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        {{ $orders->links() }}
    </div>
</div>