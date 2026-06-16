<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;

Route::get('/', function () {
    return redirect()->route('productos.index');
});

Route::get('/productos', [ProductoController::class, 'index'])
    ->name('productos.index');

Route::get('/productos/search', [ProductoController::class, 'list'])
    ->name('productos.list');

Route::post('/productos/search', [ProductoController::class, 'search'])
    ->name('productos.search');

Route::get('/productos/create', [ProductoController::class, 'create'])
    ->name('productos.create');

Route::post('/productos/create', [ProductoController::class, 'store'])
    ->name('productos.store');