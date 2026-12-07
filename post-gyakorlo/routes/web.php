<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;

Route::get('/', [AppController::class, 'Tanulok']);
Route::post('/', [AppController::class, 'TanulokBTN']);

Route::get('/szallitas', [AppController::class, 'Szallitas']);
Route::post('/szallitas', [AppController::class, 'StallitasBTN']);
