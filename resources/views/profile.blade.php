@extends('layouts.app')

@section('title', 'Mi perfil')

@section('content')
<div class="max-w-4xl mx-auto animate-fadeInUp">
    <div class="glass rounded-2xl p-8 shadow-xl border border-white/30">
        <div class="flex justify-between items-start">
            <div>
                <h1 class="text-3xl font-display font-bold text-gray-800 mb-2">Mi cuenta</h1>
                <p class="text-gray-500 mb-6">Administra tu información personal, tarjetas y direcciones.</p>
            </div>
            <div class="flex gap-3">
                <a href="{{ route('home') }}" wire:navigate class="px-4 py-2 bg-amber-100 text-amber-700 rounded-lg hover:bg-amber-200 transition">
                    📊 Dashboard
                </a>
                <a href="{{ route('welcome') }}" wire:navigate class="px-4 py-2 bg-gray-100 text-gray-600 rounded-lg hover:bg-gray-200 transition">
                    ← Volver
                </a>
            </div>
        </div>

        <!-- Aquí va el componente Livewire -->
        @livewire('profile-manager')
    </div>
</div>
@endsection