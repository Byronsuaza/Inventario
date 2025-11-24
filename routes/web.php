<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('dashboard');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');

    // Productos
    Route::get('/productos', \App\Livewire\Productos\Index::class)->name('productos.index');
    Route::get('/productos/create', \App\Livewire\Productos\Create::class)->name('productos.create');
    Route::get('/productos/{id}/edit', \App\Livewire\Productos\Edit::class)->name('productos.edit');

    // Movimientos de Stock
    Route::get('/movimientos', \App\Livewire\Movimientos\Index::class)->name('movimientos.index');
    Route::get('/movimientos/create', \App\Livewire\Movimientos\Create::class)->name('movimientos.create');

    // Reportes
    Route::get('/reportes/existencias', \App\Livewire\Reportes\Existencias::class)->name('reportes.existencias');
    Route::get('/reportes/movimientos', \App\Livewire\Reportes\Movimientos::class)->name('reportes.movimientos');

    // Alertas
    Route::get('/alertas/bajo-stock', \App\Livewire\Alertas\BajoStock::class)->name('alertas.bajo-stock');
});
