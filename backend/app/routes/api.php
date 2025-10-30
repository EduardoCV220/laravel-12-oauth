<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Laravel\Passport\Http\Middleware\EnsureClientIsResourceOwner;


Route::post('/register', [\App\Http\Controllers\AuthController::class, 'register']);
Route::post('/login', [\App\Http\Controllers\AuthController::class, 'login']);
Route::post('/change-password', [\App\Http\Controllers\AuthController::class, 'changePassword']);

Route::group(['middleware' => ['auth:api']], function () {
    Route::get('/profile', [\App\Http\Controllers\AuthController::class, 'profile']);
    Route::post('/logout', [\App\Http\Controllers\AuthController::class, 'logout']);
});

Route::middleware(EnsureClientIsResourceOwner::class)->group(function () {
    Route::get('/public/data', function () {
        return response()->json(['data' => 'This is public data accessible with client credentials.']);
    });
});

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');
