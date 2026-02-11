<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\InventarioController;

// RUTA PRINCIPAL
Route::get('/', [InventarioController::class, 'index'])->name('inventario.index');

// NUEVAS RUTAS
Route::post('/producto/crear', [InventarioController::class, 'store'])->name('producto.store');
Route::post('/producto/actualizar-minimo/{id}', [InventarioController::class, 'updateMinimo'])->name('producto.updateMinimo');

// ELIMINAR PRODUCTO
Route::delete('/producto/{id}', [InventarioController::class, 'destroy'])->name('producto.destroy');

// GUARDAR TODOS LOS MÍNIMOS (NUEVA)
Route::post('/productos/actualizar-todos', [InventarioController::class, 'updateAllMinimos'])->name('productos.updateAll');

Route::post('/plan/agregar', [InventarioController::class, 'storePlan'])->name('plan.store');
Route::delete('/plan/{id}', [InventarioController::class, 'destroyPlan'])->name('plan.destroy');

// RECETAS / COMBOS
Route::post('/combo/crear', [InventarioController::class, 'storeCombo'])->name('combo.store');
Route::delete('/combo/{id}', [InventarioController::class, 'destroyCombo'])->name('combo.destroy');

// Agrega esta nueva ruta debajo de combo.store
Route::put('/combo/{id}', [InventarioController::class, 'updateCombo'])->name('combo.update');

Route::post('/producto/{id}/ajustar', [InventarioController::class, 'adjustStock'])->name('producto.adjust');