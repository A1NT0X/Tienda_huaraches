<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\CatalogoController;
use App\Http\Controllers\CarritoController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\PedidoController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Página de inicio (pública)
Route::get('/', function () {
    return view('welcome');
})->name('welcome');

// Catálogo (público)
Route::get('/catalogo', [CatalogoController::class, 'index'])->name('catalogo');

// Rutas del carrito (públicas, para que los invitados puedan ver la página con mensaje de login)
Route::get('/carrito', [CarritoController::class, 'ver'])->name('carrito');
Route::post('/carrito/agregar/{id}', [CarritoController::class, 'agregar'])->name('carrito.agregar');
Route::delete('/carrito/eliminar/{id}', [CarritoController::class, 'eliminar'])->name('carrito.eliminar');
Route::post('/carrito/vaciar', [CarritoController::class, 'vaciar'])->name('carrito.vaciar');

// Rutas de autenticación generadas por Laravel
Auth::routes();

// Grupo de rutas protegidas (requieren inicio de sesión)
Route::middleware(['auth'])->group(function () {

    // Checkout (finalizar compra) - Usa el wrapper que extiende layouts.app
    Route::get('/checkout', function () {
        return view('checkout-wrapper');
    })->name('checkout');

    // Pedidos del usuario
    Route::get('/mis-pedidos', [PedidoController::class, 'index'])->name('mis-pedidos');
    Route::get('/pedido/{id}', [PedidoController::class, 'show'])->name('pedidos.show');

    // Perfil de usuario
    Route::view('/profile', 'profile')->name('profile');

    // Convertirse en vendedor
    Route::post('/convertirse-vendedor', [RoleController::class, 'convertirseVendedor'])->name('convertirse.vendedor');

    // Dashboard por defecto (después del login)
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Página de éxito después del pedido
    Route::get('/orden-exitosa/{id}', function ($id) {
        $order = App\Models\Order::findOrFail($id);
        return view('order-success', compact('order'));
    })->name('order.success');
});

// Rutas de administrador (requieren rol admin y autenticación)
Route::middleware(['auth', 'role:admin'])->group(function () {
    Route::view('/admin/dashboard', 'admin.dashboard')->name('admin.dashboard');
});

// Rutas de vendedor (requieren rol vendedor y autenticación)
Route::middleware(['auth', 'role:vendedor'])->group(function () {
    Route::view('/vendedor/dashboard', 'vendedor.dashboard')->name('vendedor.dashboard');
});