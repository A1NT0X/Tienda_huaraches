@extends('layouts.app')
@section('title', 'Carrito')
@section('content')
<div class="max-w-4xl mx-auto py-8">
    <h1 class="text-3xl font-bold mb-6">Carrito de compras</h1>
    @if(session('success'))
        <div class="bg-green-100 p-4 rounded mb-4">{{ session('success') }}</div>
    @endif
    @if(count($carrito) > 0)
        <table class="min-w-full bg-white shadow rounded">
            <thead>
                <tr><th>Producto</th><th>Precio</th><th>Cantidad</th><th>Subtotal</th><th>Acciones</th></tr>
            </thead>
            <tbody>
                @php $total = 0; @endphp
                @foreach($carrito as $item)
                @php $subtotal = $item['price'] * $item['cantidad']; $total += $subtotal; @endphp
                <tr>
                    <td>{{ $item['name'] }}</td>
                    <td>${{ number_format($item['price'], 2) }}</td>
                    <td>{{ $item['cantidad'] }}</td>
                    <td>${{ number_format($subtotal, 2) }}</td>
                    <td>
                        <form action="{{ route('carrito.eliminar', $item['id']) }}" method="POST">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-500">Eliminar</button>
                        </form>
                    </td>
                </tr>
                @endforeach
                <tr><td colspan="4" class="text-right font-bold">Total: ${{ number_format($total, 2) }}</td>
                    <td></td>
                </tr>
            </tbody>
        </table>
        <div class="mt-4 flex justify-between items-center">
            <form action="{{ route('carrito.vaciar') }}" method="POST">
                @csrf
                <button type="submit" class="bg-red-500 text-white px-4 py-2 rounded">Vaciar carrito</button>
            </form>
            <a href="{{ route('checkout') }}" class="bg-green-600 text-white px-6 py-2 rounded hover:bg-green-700 transition">
                Comprar ahora
            </a>
        </div>
    @else
        <p>Tu carrito está vacío. <a href="{{ route('catalogo') }}" class="text-amber-600">Seguir comprando</a></p>
    @endif
</div>
@endsection