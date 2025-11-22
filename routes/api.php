<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RegistroController;
use App\Http\Controllers\UbicacionController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// CRUD Routes for Registros
Route::apiResource('registros', RegistroController::class);

// Dependent Select Routes
Route::get('/provincias', [UbicacionController::class, 'getProvincias']);
Route::get('/distritos/{provincia_id}', [UbicacionController::class, 'getDistritos']);
Route::get('/regiones/{distrito_id}', [UbicacionController::class, 'getRegiones']);
