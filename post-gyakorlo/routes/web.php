<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AppController;

Route::get('/', [AppController::class, 'Tanulok']);
Route::post('/', [AppController::class, 'TanulokBTN']);

Route::get('/szallitas', [AppController::class, 'Szallitas']);
Route::post('/szallitas', [AppController::class, 'StallitasBTN']);

Route::get('/autok', [AppController::class, 'Autok']);
Route::post('/autok', [AppController::class, 'AutokBTN']);

Route::get('/szineszek', [AppController::class, 'Szineszek']);
Route::post('/szineszek', [AppController::class, 'SzineszekBTN']);
