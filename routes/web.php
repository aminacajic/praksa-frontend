<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StraniceController;

Route::get('/', [StraniceController::class, 'pocetna']);
Route::get('/o-nama', [StraniceController::class, 'oNama']);
Route::get('/kontakt', [StraniceController::class, 'kontakt']);
