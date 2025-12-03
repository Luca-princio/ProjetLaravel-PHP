<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ColisController;

Route::get('/', [ColisController::class, 'home_index']);

Route::get('/register', [ColisController::class, 'register_index']);

Route::post('/register', [ColisController::class, 'register_new_colis']);

Route::get('/tracking', [ColisController::class, 'tracking_index']);

Route::post('/tracking', [ColisController::class, 'tracking_search']);
