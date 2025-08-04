<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\MovementController;

Auth::routes();

Route::middleware(['auth'])->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    
    // Productos
    Route::resource('products', ProductController::class);
    
    // Movimientos
    Route::get('movements', [MovementController::class, 'index'])->name('movements.index');
});