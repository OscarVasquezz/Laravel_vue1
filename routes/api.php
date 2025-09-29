<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LoginController;
use App\Http\Controllers\ProductoController;
use App\Http\Controllers\UserController;

Route::prefix('{tenant}')->group(function () {

    // Login POST
    Route::post('/login', [LoginController::class, 'login']);

    // Logout con token
    Route::middleware('auth:sanctum')->post('/logout', [LoginController::class, 'logout']);

    // Productos CRUD
    Route::middleware('auth:sanctum')->apiResource('/productos', ProductoController::class);

    // Usuarios CRUD
    Route::middleware('auth:sanctum')->apiResource('/usuarios', UserController::class);
});
