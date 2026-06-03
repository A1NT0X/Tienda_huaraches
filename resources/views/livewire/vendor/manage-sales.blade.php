<div>
    <div class="bg-white rounded-2xl shadow-sm p-6">
        <div class="flex justify-between items-center mb-4 flex-wrap gap-2">
            <h3 class="text-xl font-semibold">Mis Ventas</h3>
            <div class="bg-green-100 text-green-800 px-4 py-2 rounded-lg text-sm font-medium">
                💰 Ganancias totales: ${{ number_format($totalEarnings, 2) }}
            </div>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full bg-white">
                <thead>
                    <tr class="border-b">
                        <th>ID Pedido</th>
                        <th>Comprador</th>
                        <th>Producto</th>
                        <th>Cantidad</th>
                        <th>Precio unitario</th>
                        <th>Subtotal</th>
                        <th>Fecha</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sales as $sale)
                    <tr class="border-b">
                        <td class="py-2">#{{ $sale->order_id }}</td>
                        <td class="py-2">{{ $sale->order->user->name ?? 'N/A' }}</td>
                        <td class="py-2">{{ $sale->product->name ?? 'Producto eliminado' }}</td>
                        <td class="py-2">{{ $sale->quantity }}</td>
                        <td class="py-2">${{ number_format($sale->price, 2) }}</td>
                        <td class="py-2">${{ number_format($sale->price * $sale->quantity, 2) }}</td>
                        <td class="py-2">{{ $sale->created_at->format('d/m/Y') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="py-4 text-center text-gray-500">No has realizado ventas aún.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="mt-4">
            {{ $sales->links() }}
        </div>
    </div>
</div>