@extends('layouts.app')
@section('title', 'Pedido realizado')
@section('content')
<div class="max-w-2xl mx-auto py-12 text-center">
    <div class="bg-white rounded-xl shadow p-8">
        <div class="text-6xl mb-4">🎉</div>
        <h1 class="text-3xl font-bold mb-2">¡Pedido realizado con éxito!</h1>
        <p class="text-gray-600 mb-4">Tu número de pedido es <strong>#{{ $order->id }}</strong></p>
        <p>Recibirás un correo de confirmación próximamente.</p>
        <a href="{{ route('catalogo') }}" class="mt-6 inline-block bg-amber-600 text-white px-6 py-2 rounded-lg hover:bg-amber-700">Seguir comprando</a>
    </div>
</div>
@endsection