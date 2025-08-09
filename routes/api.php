<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\DemandaController;
use App\Http\Controllers\ConfiguracaoController;

// Categorias
Route::get('/categorias',  [CategoriaController::class, 'index']);
Route::post('/categorias', [CategoriaController::class, 'store']);
Route::delete('/categorias/{categoria}', [CategoriaController::class, 'destroy']);

// Demandas
Route::get('/demandas',   [DemandaController::class, 'index']);
Route::post('/demandas',  [DemandaController::class, 'store']);
Route::delete('/demandas/{demanda}', [DemandaController::class, 'destroy']);

// Config
Route::get('/config', [ConfiguracaoController::class, 'show']);
Route::put('/config', [ConfiguracaoController::class, 'update']);
