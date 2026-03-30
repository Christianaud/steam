<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\JeuxController;
use App\Http\Controllers\Api\JeuAPIController;
use App\Http\Controllers\Api\UsagerAPIController;

Route::get('/test', function () {
    return ['message' => 'API fonctionnelle'];
});

// Routes publiques (sans authentification)
Route::post('/login', [UsagerAPIController::class, 'login']);
Route::post('/logout', [UsagerAPIController::class, 'logout'])->middleware('auth:sanctum');


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/jeux', [JeuAPIController::class, 'index'])->middleware('abilities:read-jeux');// pour faire les routes à tout jamais
    Route::get('/jeux/{jeu}', [JeuAPIController::class, 'show']);
    Route::post('/refresh-token', [UsagerAPIController::class, 'refreshToken']);
});