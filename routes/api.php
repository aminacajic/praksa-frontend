<?php

use App\Http\Controllers\SportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;

Route::get('/sportovi', [SportController::class, 'index']);
Route::get('/sportovi/pretraga', [SportController::class, 'search']);
Route::delete('/sportovi/{id}', [SportController::class, 'destroy']);
Route::post('/sportovi', [SportController::class, 'store']);
Route::post('/sportovi/{id}', [SportController::class, 'update']); // POST umjesto PUT zbog slika i FormData

Route::post('/sportisti', [SportController::class, 'storeSportista']);
Route::delete('/sportisti/{id}', [SportController::class, 'destroySportista']);
Route::post('/sportisti/{id}', [SportController::class, 'updateSportista']); // POST zbog uploada slika

Route::post('/login', [AuthController::class, 'login']);
