<?php

namespace App\Http\Controllers;

class AdminController extends Controller
{
    public function index()
    {
        if (!session()->has('user_id')) {
            return redirect('/');
        }

        if (session('user_role') !== 'admin') {
            return redirect('/');
        }

        return view('admin');
    }
}