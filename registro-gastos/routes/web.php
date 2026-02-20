<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GastoController;

Route::get('/', [GastoController::class, 'index'])->name('gastos.index');
Route::post('/gastos', [GastoController::class, 'store'])->name('gastos.store');
Route::post('/gastos/limpiar', [GastoController::class, 'limpiar'])->name('gastos.limpiar');
Route::get('/gastos',function(){
    return redirect()->route('gastos.index');
});
Route::post('/gastos/eliminar/{index}', [GastoController::class, 'eliminar'])
    ->name('gastos.eliminar');