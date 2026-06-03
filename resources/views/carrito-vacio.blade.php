@extends('layouts.app')

@section('title', 'Carrito')

@section('content')
    <div class="max-w-4xl mx-auto py-8">
        <h1 class="text-3xl font-bold mb-6">Carrito de compras</h1>
        <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-12 text-center">
            <div class="text-6xl mb-4">🛒</div>
            <p class="text-gray-500 text-lg mb-4">Debes iniciar sesión para ver tu carrito y comprar productos.</p>
            <a href="{{ route('login') }}"
                class="inline-block bg-amber-600 text-white px-6 py-2 rounded-lg hover:bg-amber-700 transition">
                Iniciar sesión
            </a>
            <p class="mt-4 text-sm text-gray-400">¿No tienes cuenta? <a href="{{ route('register') }}"
                    class="text-amber-600 hover:underline">Regístrate aquí</a></p>
        </div>
    </div>
@endsection