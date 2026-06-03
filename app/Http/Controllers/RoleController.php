<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Spatie\Permission\Models\Role;

class RoleController extends Controller
{
    public function convertirseVendedor()
    {
        // Asegurar que el rol 'vendedor' existe
        $role = Role::firstOrCreate(['name' => 'vendedor', 'guard_name' => 'web']);
        
        $user = Auth::user();
        
        // Verificar que el usuario no sea ya vendedor o admin
        if ($user->hasRole('vendedor') || $user->hasRole('admin')) {
            return redirect()->route('welcome')->with('error', 'Ya tienes un rol superior.');
        }
        
        // Asignar el rol
        $user->assignRole('vendedor');
        
        return redirect()->route('welcome')->with('success', '¡Felicidades! Ahora eres vendedor. Puedes acceder a tu panel.');
    }
}