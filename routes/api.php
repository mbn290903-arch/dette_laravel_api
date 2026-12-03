<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\UserController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {

    // Route publique
    Route::post('/login', [AuthController::class, 'login']);

    // Routes protégées
    Route::middleware('auth:api')->group(function () {
        Route::post('/clients/telephone', [ClientController::class, 'findByPhone']);
        Route::post('/clients', [ClientController::class, 'store']);
        Route::get('/clients', [ClientController::class, 'index']);
        Route::get('/clients/{id}', [ClientController::class, 'show']);
        Route::post('/clients/{id}/dettes', [ClientController::class, 'clientDettes']);
        Route::post('/clients/{id}/user', [ClientController::class, 'clientUser']);

        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
    });
});
