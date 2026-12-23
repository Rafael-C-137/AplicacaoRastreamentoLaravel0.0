<?php
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\EtapaController;
use App\Http\Controllers\FreteController;
use Illuminate\Support\Facades\Route;
Route::get('/ola', fn () => response()->json(['message' => 'Ola mundo']));
Route::get('/rastreamento/{codigo}', [FreteController::class, 'rastreamento']);
Route::apiResource('clientes', ClienteController::class);
Route::apiResource('fretes', FreteController::class);
Route::apiResource('etapas', EtapaController::class);
