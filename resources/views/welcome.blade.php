@extends('layouts.app')

@section('title', 'Inicio')

@section('content')
{{-- Mensajes flash --}}
@if(session('success'))
    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
        {{ session('success') }}
    </div>
@endif
@if(session('error'))
    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
        {{ session('error') }}
    </div>
@endif

<div class="relative overflow-hidden rounded-3xl bg-gradient-to-br from-amber-50 to-orange-100 p-8 md:p-12 mb-16 shadow-xl">
    <div class="absolute top-0 right-0 w-72 h-72 bg-amber-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse"></div>
    <div class="absolute bottom-0 left-0 w-72 h-72 bg-orange-300 rounded-full mix-blend-multiply filter blur-3xl opacity-20 animate-pulse delay-700"></div>
    
    <div class="relative z-10 text-center">
        <h1 class="text-5xl md:text-7xl font-bold bg-gradient-to-r from-amber-800 to-amber-600 bg-clip-text text-transparent animate-fadeInUp">
            Huaraches artesanales
        </h1>
        <p class="text-xl md:text-2xl text-gray-700 mt-4 max-w-2xl mx-auto animate-fadeInUp delay-100">
            Calzado hecho a mano con amor y tradición mexicana.
        </p>
        <div class="mt-8 animate-fadeInUp delay-200">
            <a href="{{ route('catalogo') }}" wire:navigate class="inline-block bg-gradient-to-r from-amber-600 to-amber-500 text-white px-8 py-4 rounded-full text-lg font-semibold shadow-lg hover:shadow-2xl hover:scale-105 transition-all duration-300">
                ✨ Ver catálogo ✨
            </a>
        </div>
    </div>
</div>

{{-- Botón para convertirse en vendedor (solo para usuarios logueados que no son vendedores ni admin) --}}
@auth
    @if(!auth()->user()->hasRole('vendedor') && !auth()->user()->hasRole('admin'))
        <div class="max-w-md mx-auto mt-6 mb-12 text-center">
            <form method="POST" action="{{ route('convertirse.vendedor') }}">
                @csrf
                <button type="submit" class="bg-green-600 hover:bg-green-700 text-white font-bold py-3 px-8 rounded-full shadow-md transition-transform transform hover:scale-105 inline-flex items-center gap-2">
                    🛍️ Convertirme en vendedor
                </button>
            </form>
            <p class="text-sm text-gray-500 mt-2">Vende tus propios huaraches y gestiona tu tienda.</p>
        </div>
    @endif
@endauth

<div class="grid md:grid-cols-3 gap-8 mt-12">
    <div class="group bg-white rounded-2xl shadow-lg overflow-hidden card-hover transition-all duration-300 border border-gray-100">
        <div class="p-6 text-center">
            <div class="text-5xl mb-4 group-hover:scale-110 transition-transform duration-300">🥾</div>
            <h3 class="font-display text-2xl font-semibold mb-2">Hechos a mano</h3>
            <p class="text-gray-500">Cada par es único, elaborado por artesanos mexicanos.</p>
        </div>
    </div>
    <div class="group bg-white rounded-2xl shadow-lg overflow-hidden card-hover transition-all duration-300 border border-gray-100">
        <div class="p-6 text-center">
            <div class="text-5xl mb-4 group-hover:scale-110 transition-transform duration-300">🌿</div>
            <h3 class="font-display text-2xl font-semibold mb-2">Materiales naturales</h3>
            <p class="text-gray-500">Cuero vegetal y suela de hule reciclado.</p>
        </div>
    </div>
    <div class="group bg-white rounded-2xl shadow-lg overflow-hidden card-hover transition-all duration-300 border border-gray-100">
        <div class="p-6 text-center">
            <div class="text-5xl mb-4 group-hover:scale-110 transition-transform duration-300">🚚</div>
            <h3 class="font-display text-2xl font-semibold mb-2">Envíos a todo México</h3>
            <p class="text-gray-500">Entrega rápida y segura, garantizada.</p>
        </div>
    </div>
</div>

<div class="mt-20 text-center">
    <h2 class="text-3xl md:text-4xl font-display font-bold text-gray-800">¿Por qué elegirnos?</h2>
    <div class="w-24 h-1 bg-amber-500 mx-auto mt-4 rounded-full"></div>
    <p class="mt-6 text-gray-600 max-w-2xl mx-auto">Más de 20 años de tradición familiar, combinando técnicas ancestrales con comodidad moderna.</p>
</div>
@endsection