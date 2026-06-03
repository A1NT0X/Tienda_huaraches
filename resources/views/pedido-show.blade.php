@extends('layouts.app')

@section('title', 'Detalle del pedido')

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4 sm:px-6 lg:px-8">
    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
        <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
            <h1 class="text-2xl font-display font-bold text-gray-800">Pedido #{{ $pedido->id }}</h1>
            <p class="text-gray-500 text-sm">Realizado el {{ $pedido->created_at->format('d/m/Y \a \l\a\s H:i') }}</p>
        </div>
        <div class="p-6 space-y-6">
            <!-- Estado y total -->
            <div class="flex justify-between items-center">
                <div>
                    <span class="text-sm text-gray-500">Estado actual</span>
                    <p>
                        @php
                            $badgeClass = match($pedido->status) {
                                'completed' => 'bg-green-100 text-green-800',
                                'processing' => 'bg-blue-100 text-blue-800',
                                'pending' => 'bg-yellow-100 text-yellow-800',
                                'cancelled' => 'bg-red-100 text-red-800',
                                default => 'bg-gray-100 text-gray-800'
                            };
                        @endphp
                        <span class="px-3 py-1 text-sm rounded-full {{ $badgeClass }}">
                            {{ ucfirst($pedido->status) }}
                        </span>
                    </p>
                </div>
                <div class="text-right">
                    <span class="text-sm text-gray-500">Total pagado</span>
                    <p class="text-2xl font-bold text-gray-800">${{ number_format($pedido->total, 2) }}</p>
                </div>
            </div>

            <!-- Productos -->
            <div>
                <h2 class="text-lg font-semibold mb-3">Productos</h2>
                <div class="border rounded-lg overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Producto</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Cantidad</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Precio unitario</th>
                                <th class="px-4 py-2 text-left text-xs font-medium text-gray-500">Subtotal</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-100">
                            @foreach($pedido->items as $item)
                            <tr>
                                <td class="px-4 py-2 text-sm">{{ $item->product->name ?? 'Producto eliminado' }}</td>
                                <td class="px-4 py-2 text-sm">{{ $item->quantity }}</td>
                                <td class="px-4 py-2 text-sm">${{ number_format($item->price, 2) }}</td>
                                <td class="px-4 py-2 text-sm">${{ number_format($item->price * $item->quantity, 2) }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Botón volver -->
            <div class="text-right">
                <a href="{{ route('mis-pedidos') }}" class="inline-block text-amber-600 hover:underline">← Volver a mis pedidos</a>
            </div>
        </div>
    </div>
</div>
@endsection