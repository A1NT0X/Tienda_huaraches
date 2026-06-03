@extends('layouts.app')

@section('title', 'Admin - Dashboard')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="bg-gradient-to-r from-amber-50 to-orange-50 rounded-2xl p-6 mb-8">
        <h1 class="text-3xl font-bold text-gray-800">Panel de Administrador</h1>
        <p class="text-gray-600">Gestiona usuarios, productos, pedidos y más.</p>
    </div>

    <div x-data="{ tab: 'users' }" class="bg-white rounded-2xl shadow-sm overflow-hidden">
        <div class="border-b border-gray-200">
            <nav class="flex flex-wrap">
                <button @click="tab = 'users'" :class="{'bg-amber-100 text-amber-700 border-b-2 border-amber-500': tab === 'users'}" class="px-4 py-2 text-sm font-medium transition">👥 Usuarios</button>
                <button @click="tab = 'orders'" :class="{'bg-amber-100 text-amber-700 border-b-2 border-amber-500': tab === 'orders'}" class="px-4 py-2 text-sm font-medium transition">📦 Pedidos</button>
                <button @click="tab = 'products'" :class="{'bg-amber-100 text-amber-700 border-b-2 border-amber-500': tab === 'products'}" class="px-4 py-2 text-sm font-medium transition">👟 Productos</button>
            </nav>
        </div>
        <div class="p-6">
            <div x-show="tab === 'users'">
                @livewire('admin.manage-users')
            </div>
            <div x-show="tab === 'orders'">
                @livewire('admin.manage-orders')
            </div>
            <div x-show="tab === 'products'">
                @livewire('products.manage-products')
            </div>
        </div>
    </div>
</div>
@endsection