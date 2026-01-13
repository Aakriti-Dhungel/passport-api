<?php

use App\Http\Controllers\Api\UserAuthController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:api');

Route::post('/register', [UserAuthController::class, 'register']);
Route::get('/login', [UserAuthController::class, 'login']);

Route::post('/logout', [UserAuthController::class, 'logout'])->middleware('auth:api');
