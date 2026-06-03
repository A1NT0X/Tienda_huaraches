@extends('layouts.app')

@section('title', 'Vendedor - Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl p-6 mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Panel de Vendedor</h1>
        <p class="text-gray-600">Administra tu inventario y ventas.</p>
    </div>

    <div x-data="{ tab: 'products' }" class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="border-b border-gray-200">
            <nav class="flex flex-wrap">
                <button @click="tab = 'products'" :class="{'bg-amber-100 text-amber-700 border-b-2 border-amber-500': tab === 'products'}" class="px-4 py-2 text-sm font-medium transition">
                    📦 Mis Productos
                </button>
                <button @click="tab = 'sales'" :class="{'bg-amber-100 text-amber-700 border-b-2 border-amber-500': tab === 'sales'}" class="px-4 py-2 text-sm font-medium transition">
                    💰 Mis Ventas
                </button>
            </nav>
        </div>
        <div class="p-6">
            <div x-show="tab === 'products'">
                @livewire('vendor.manage-products')
            </div>
            <div x-show="tab === 'sales'">
                @livewire('vendor.manage-sales')
            </div>
        </div>
    </div>
</div>
@endsection