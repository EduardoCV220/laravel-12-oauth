<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;



Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::post('/change-password', [\App\Http\Controllers\AuthController::class, 'changePassword']);

Route::group(['middleware' => ['auth:sanctum']], function () {
    Route::get('/profile', [\App\Http\Controllers\AuthController::class, 'profile']);
    Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout']);
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
