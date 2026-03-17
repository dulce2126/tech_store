<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\VendedorController;
use App\Http\Controllers\CompradorController;

Route::get('/', [AuthController::class,'loginForm']);
Route::post('/login', [AuthController::class,'login']);
Route::get('/register', [AuthController::class, 'registerForm']);
Route::post('/register', [AuthController::class, 'register']);
Route::get('/logout', [AuthController::class,'logout']);

Route::get('/admin',[AdminController::class,'index']);
Route::get('/vendedor',[VendedorController::class,'index']);
Route::get('/comprador',[CompradorController::class,'index']);