<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use \App\Http\Controllers\ConfiguracaoController;

Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
Route::post('/categorias', [DashboardController::class, 'storeCategoria'])->name('categorias.store');
Route::delete('/categorias/{categoria}', [DashboardController::class, 'destroyCategoria'])->name('categorias.destroy');
Route::post('/demandas', [DashboardController::class, 'storeDemanda'])->name('demandas.store');
Route::delete('/demandas/{demanda}', [DashboardController::class, 'destroyDemanda'])->name('demandas.destroy');

// config rápida pelo dashboard
Route::put('/config', [ConfiguracaoController::class, 'update'])
  ->name('config.update');
