<?php

use App\Http\Controllers\SportController;
use Illuminate\Support\Facades\Route;

Route::get('/sportovi', [SportController::class, 'index']);

Route::get('/sportovi/pretraga', [SportController::class, 'search']);

Route::delete('/sportovi/{id}', [SportController::class, 'destroy']);

Route::post('/sportovi', [SportController::class, 'store']);
