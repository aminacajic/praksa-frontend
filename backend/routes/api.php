<?php

use App\Http\Controllers\SportController;
use App\Http\Controllers\SportistaController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

// javne
Route::get('/sportovi', [SportController::class, 'index']);
Route::get('/sportovi/pretraga', [SportController::class, 'search']);
Route::post('/login', [AuthController::class, 'login'])->name('login');

// samo prijavljeni
Route::middleware('auth:sanctum')->group(function () {

    Route::post('/sportovi', [SportController::class, 'store']);
    Route::put('/sportovi/{id}', [SportController::class, 'update']);
    Route::delete('/sportovi/{id}', [SportController::class, 'destroy']);

    Route::post('/sportisti', [SportistaController::class, 'store']);
    Route::put('/sportisti/{id}', [SportistaController::class, 'update']);
    Route::delete('/sportisti/{id}', [SportistaController::class, 'destroy']);
});
