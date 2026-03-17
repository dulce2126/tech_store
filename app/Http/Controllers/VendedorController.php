<?php

namespace App\Http\Controllers;

class VendedorController extends Controller
{
    public function index()
    {
        if (!session()->has('user_id')) {
            return redirect('/');
        }

        if (session('user_role') !== 'vendedor') {
            return redirect('/');
        }

        return view('vendedor');
    }
}
