<?php

use App\Http\Controllers\API\AuthController;
use App\Http\Controllers\API\FavoriteController;
use App\Http\Controllers\API\ImageController;
use App\Http\Controllers\API\PropertyController;
use App\Http\Controllers\API\VisitController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\API\AlertController;
use App\Http\Controllers\API\MessageController;

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::get('/properties', [PropertyController::class, 'index']);
Route::get('/properties/{id}', [PropertyController::class, 'show']);

Route::middleware('auth:sanctum')->group(function () {
      // Messagerie
    Route::get('/conversations', [MessageController::class, 'conversations']);
    Route::get('/conversations/{id}/messages', [MessageController::class, 'messages']);
    Route::post('/messages', [MessageController::class, 'send']);

    // Alertes
    Route::get('/alerts', [AlertController::class, 'index']);
    Route::post('/alerts', [AlertController::class, 'store']);
    Route::delete('/alerts/{id}', [AlertController::class, 'destroy']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::middleware('role:agent,admin')->group(function () {
        Route::post('/properties', [PropertyController::class, 'store']);
        Route::put('/properties/{id}', [PropertyController::class, 'update']);
        Route::delete('/properties/{id}', [PropertyController::class, 'destroy']);
        Route::post('/properties/{id}/images', [ImageController::class, 'store']);
        Route::put('/visits/{id}', [VisitController::class, 'update']);
    });

    Route::get('/favorites', [FavoriteController::class, 'index']);
    Route::post('/favorites/{propertyId}', [FavoriteController::class, 'store']);
    Route::delete('/favorites/{propertyId}', [FavoriteController::class, 'destroy']);

    Route::post('/visits', [VisitController::class, 'store']);
    Route::get('/visits', [VisitController::class, 'index']);
});
