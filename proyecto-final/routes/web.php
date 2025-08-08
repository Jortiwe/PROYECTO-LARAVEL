<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoController;

Route::get('/', [ProductoController::class, 'index'])->name('producto.index');
Route::post('/generar', [ProductoController::class, 'generar'])->name('producto.generar');

Route::get('/lista', [ProductoController::class, 'lista'])->name('producto.lista');
Route::get('/qr/{id}', [ProductoController::class, 'qr'])->name('producto.qr');

Route::prefix('producto')->group(function () {
    Route::get('crear', [ProductoController::class, 'crear'])->name('producto.crear');        // estática
    Route::post('', [ProductoController::class, 'guardar'])->name('producto.guardar');        // POST /producto
    Route::get('{id}/editar', [ProductoController::class, 'editar'])->name('producto.editar'); // dinámica con id
    Route::put('{id}', [ProductoController::class, 'actualizar'])->name('producto.actualizar');// dinámica con id
    Route::delete('{id}', [ProductoController::class, 'eliminar'])->name('producto.eliminar');// dinámica con id
    Route::get('{id}', [ProductoController::class, 'mostrar'])->name('producto.mostrar');      // dinámica con id, al final
});
