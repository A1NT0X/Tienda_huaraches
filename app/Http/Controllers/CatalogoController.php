<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CatalogoController extends Controller
{
    public function index()
    {
        $productos = Product::latest()->paginate(12);
        return view('catalogo', compact('productos'));
    }
}