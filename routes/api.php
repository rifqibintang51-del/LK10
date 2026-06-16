<?php

use App\Http\Controllers\ApiUserController;
use Illuminate\Support\Facades\Route;

Route::get('/users', [ApiUserController::class, 'index']);
Route::get('/users/{id}', [ApiUserController::class, 'show'])->where('id', '[0-9]+');
Route::post('/users', [ApiUserController::class, 'store']);
