<?php

use App\Http\Controllers\Api;
use Illuminate\Support\Facades\Route;

Route::post('/login', [Api\AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [Api\AuthController::class, 'logout']);

    Route::get('/flocks', [Api\FlockController::class, 'index']);
    Route::post('/flocks', [Api\FlockController::class, 'store']);
    Route::get('/flocks/{flock}', [Api\FlockController::class, 'show']);
    Route::put('/flocks/{flock}', [Api\FlockController::class, 'update']);

    Route::get('/vaccinations', [Api\VaccinationController::class, 'index']);
    Route::post('/vaccinations/{vaccination}/perform', [Api\VaccinationController::class, 'perform']);

    Route::get('/inputs', [Api\InputController::class, 'index']);
    Route::get('/inputs/{input}', [Api\InputController::class, 'show']);
});
