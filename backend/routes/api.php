<?php

use App\Http\Controllers\SportController;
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

    Route::post('/sportisti', [SportController::class, 'storeSportista']);
    Route::put('/sportisti/{id}', [SportController::class, 'updateSportista']);
    Route::delete('/sportisti/{id}', [SportController::class, 'destroySportista']);
});
