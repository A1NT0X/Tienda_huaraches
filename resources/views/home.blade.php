@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
        <!-- Bienvenida -->
        <div
            class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl p-6 md:p-8 mb-10 shadow-md border border-amber-100 animate-fadeInUp">
            <div class="flex flex-col md:flex-row justify-between items-start md:items-center">
                <div>
                    <h1 class="text-2xl md:text-3xl font-display font-bold text-gray-800">
                        ¡Hola, {{ Auth::user()->name }}! 👋
                    </h1>
                    <p class="text-gray-600 mt-1">Bienvenido a tu panel de control. Aquí tienes un resumen de tu actividad.
                    </p>
                </div>
                <div class="mt-4 md:mt-0">
                    <span
                        class="inline-block px-4 py-2 bg-white/60 backdrop-blur-sm rounded-full text-sm font-medium shadow-sm">
                        @php $roles = auth()->user()->getRoleNames(); @endphp
                        @if($roles->contains('admin'))
                            🛡️ Administrador
                        @elseif($roles->contains('vendedor'))
                            🛍️ Vendedor
                        @else
                            👟 Cliente
                        @endif
                    </span>
                </div>
            </div>
        </div>

        <!-- Tarjetas de estadísticas -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
            <div
                class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-all duration-200 animate-fadeInUp delay-100">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Pedidos realizados</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $pedidosCount }}</p>
                    </div>
                    <div class="text-3xl text-amber-500">📦</div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-all duration-200 animate-fadeInUp delay-150">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Productos en carrito</p>
                        <p class="text-2xl font-bold text-gray-800">{{ $carritoCount }}</p>
                    </div>
                    <div class="text-3xl text-amber-500">🛒</div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-all duration-200 animate-fadeInUp delay-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Total gastado</p>
                        <p class="text-2xl font-bold text-gray-800">${{ number_format($totalGastado, 2) }}</p>
                    </div>
                    <div class="text-3xl text-amber-500">💰</div>
                </div>
            </div>
            <div
                class="bg-white rounded-xl shadow-sm p-5 border border-gray-100 hover:shadow-md transition-all duration-200 animate-fadeInUp delay-300">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-500 text-sm">Miembro desde</p>
                        <p class="text-md font-semibold text-gray-800">{{ Auth::user()->created_at->format('d/m/Y') }}</p>
                    </div>
                    <div class="text-3xl text-amber-500">🎉</div>
                </div>
            </div>
        </div>

        <!-- Últimos pedidos -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 mb-12 overflow-hidden animate-fadeInUp delay-100">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <h2 class="font-display text-xl font-semibold text-gray-800">📋 Últimos pedidos</h2>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">ID
                                Pedido</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Fecha
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">Total
                            </th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Estado</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                Acción</th>
                        </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-100">
                        @forelse($ultimosPedidos as $pedido)
                            <tr class="hover:bg-gray-50 transition">
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">#{{ $pedido->id }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    {{ $pedido->created_at->format('d/m/Y') }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                    ${{ number_format($pedido->total, 2) }}</td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    @php
                                        $badgeClass = match ($pedido->status) {
                                            'completed' => 'bg-green-100 text-green-800',
                                            'processing' => 'bg-blue-100 text-blue-800',
                                            'pending' => 'bg-yellow-100 text-yellow-800',
                                            default => 'bg-gray-100 text-gray-800'
                                        };
                                    @endphp
                                    <span class="px-2 py-1 text-xs rounded-full {{ $badgeClass }}">
                                        {{ ucfirst($pedido->status) }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ route('pedidos.show', $pedido->id) }}"
                                        class="text-amber-600 hover:text-amber-800">Ver detalle →</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-6 py-12 text-center text-gray-500">
                                    Aún no has realizado ningún pedido. <a href="{{ route('catalogo') }}"
                                        class="text-amber-600 hover:underline">¡Comienza a comprar!</a>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if($ultimosPedidos->count() > 0)
                <div class="px-6 py-4 border-t border-gray-100 text-right">
                    <a href="{{ route('mis-pedidos') }}" class="text-amber-600 hover:text-amber-800 text-sm font-medium">Ver
                        todos los pedidos →</a>
                </div>
            @endif
        </div>

        <!-- Productos recomendados -->
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden animate-fadeInUp delay-200">
            <div class="px-6 py-4 border-b border-gray-100 bg-gray-50/50">
                <h2 class="font-display text-xl font-semibold text-gray-800">👟 Productos que te pueden gustar</h2>
            </div>
            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
                @forelse($productosRecomendados as $producto)
                    <div class="group rounded-xl overflow-hidden shadow-sm hover:shadow-md transition-all duration-200">
                        <div class="h-40 bg-gray-100 flex items-center justify-center">
                            @if($producto->image)
                                <img src="{{ Storage::url($producto->image) }}" alt="{{ $producto->name }}"
                                    class="h-full w-full object-cover">
                            @else
                                <span class="text-5xl">🩰</span>
                            @endif
                        </div>
                        <div class="p-4">
                            <h3 class="font-semibold text-gray-800">{{ $producto->name }}</h3>
                            <p class="text-amber-600 font-bold mt-1">${{ number_format($producto->price, 2) }}</p>

                            @if($producto->stock > 0)
                                <form action="{{ route('carrito.agregar', $producto->id) }}" method="POST" class="mt-3">
                                    @csrf
                                    <input type="hidden" name="cantidad" value="1">
                                    <button type="submit"
                                        class="w-full bg-amber-50 text-amber-700 py-2 rounded-lg text-sm font-medium hover:bg-amber-100 transition">
                                        Agregar al carrito
                                    </button>
                                </form>
                            @else
                                <div class="mt-3 w-full bg-gray-100 text-gray-400 py-2 rounded-lg text-sm font-medium text-center">
                                    Agotado
                                </div>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="col-span-full text-center py-8 text-gray-500">
                        Próximamente más productos...
                    </div>
                @endforelse
            </div>
        </div>
@endsection