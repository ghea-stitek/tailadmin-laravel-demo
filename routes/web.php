<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\UserController;

Route::middleware(['auth'])->group(function () {
    //routing untuk modul barang
    Route::resource('barang', BarangController::class)->only(['index', 'update', 'destroy','store']);

    //routing untuk modul user account
    Route::resource('users', UserController::class)->only(['index', 'store', 'update', 'destroy']);

    Route::get('/', function () {
        return view('pages.dashboard.ecommerce', ['title' => 'E-commerce Dashboard']);
    })->name('dashboard');
    
});


