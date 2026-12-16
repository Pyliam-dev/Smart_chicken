<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsersController;

// Return the authenticated Sanctum user.
Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Register index, store, show, update, and destroy user endpoints.
Route::apiResource('users', UsersController::class);
