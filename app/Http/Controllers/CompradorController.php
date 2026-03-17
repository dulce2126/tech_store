<?php

namespace App\Http\Controllers;

use App\Models\Product;

class CompradorController extends Controller
{
    public function index()
    {
        if (!session()->has('user_id')) {
            return redirect('/');
        }

        if (session('user_role') !== 'comprador') {
            return redirect('/');
        }

        $productos = Product::all();

        return view('comprador', compact('productos'));
    }
}