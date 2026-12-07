<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\EcosystemController;
use App\Http\Controllers\Api\SatkerController;
use Illuminate\Support\Facades\Route;

Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:10,1');

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/me', [AuthController::class, 'me']);
    Route::post('/logout', [AuthController::class, 'logout']);

    Route::get('/dashboard', [DashboardController::class, 'index']);

    Route::get('/satkers', [SatkerController::class, 'index']);
    Route::get('/satkers/{id}', [SatkerController::class, 'show']);
    Route::post('/satkers', [SatkerController::class, 'store']);
    Route::patch('/satkers/{id}', [SatkerController::class, 'update']);

    Route::get('/vendors', [EcosystemController::class, 'vendors']);
    Route::get('/business-areas', [EcosystemController::class, 'businessAreas']);
    Route::get('/acquisitions', [EcosystemController::class, 'acquisitions']);
    Route::patch('/acquisitions/{id}', [EcosystemController::class, 'updateAcquisition']);
    Route::get('/activities', [EcosystemController::class, 'activities']);
    Route::post('/activities', [EcosystemController::class, 'storeActivity']);
});
