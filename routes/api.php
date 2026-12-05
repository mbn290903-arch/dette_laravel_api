<?php

use App\Http\Controllers\Api\ArticleController;
use App\Http\Controllers\RegisterClientController;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\UserController;
use App\Http\Controllers\Api\DetteController;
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
        Route::post('/register', [RegisterClientController::class, 'store']);
        Route::get('/users', [UserController::class, 'index']);
        Route::post('/users', [UserController::class, 'store']);
        Route::middleware('boutiquier')->group(function () {
            Route::post('/articles', [ArticleController::class, 'store']);
            Route::get('/articles', [ArticleController::class, 'index']);
            Route::get('/articles/{id}', [ArticleController::class, 'show']);
            Route::post('/articles/libelle', [ArticleController::class, 'search']);
            Route::post('/dettes', [DetteController::class, 'store']);
        });
    });
});
