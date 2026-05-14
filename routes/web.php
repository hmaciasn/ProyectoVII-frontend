<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\AuthController;

Route::get('/', fn () => view('inicio'))->name('home');

Route::get('/productos', fn () => view('productos.index'))
    ->name('productos.index');

Route::get('/categorias', fn () => view('categorias.index'))
    ->name('categorias.index');

Route::get('/carrito', fn () => view('carrito.index'))
    ->name('carrito.index');

Route::get('/contacto', fn () => view('contacto.index'))
    ->name('contacto.index');

Route::get('/productos-json', [ProductoController::class, 'json'])
    ->name('productos.json');

Route::middleware('auth')->group(function () {

    Route::get('/productos/crear', function () {

        if (!auth()->user()->is_admin) {
            abort(403);
        }

        return app(\App\Http\Controllers\ProductoController::class)->create();

    });

    Route::post('/productos/guardar', function (\Illuminate\Http\Request $request) {

        if (!auth()->user()->is_admin) {
            abort(403);
        }

        return app(\App\Http\Controllers\ProductoController::class)->store($request);

    });

});

Route::get('/login', [AuthController::class, 'loginForm'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::post('/logout', [AuthController::class, 'logout']);

Route::get('/dashboard', function () {

    if (!auth()->user()->is_admin) {
        return redirect('/productos');
    }

    return view('dashboard');

})->middleware('auth')->name('dashboard');
