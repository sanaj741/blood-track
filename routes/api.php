<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\BloodBagController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\RefrigeratorRiskAnalysisController;
use App\Http\Controllers\Api\TemperatureLogController;
use Illuminate\Support\Facades\Route;

Route::middleware('throttle:60,1')->group(function () {

    Route::post('/v1/login', [AuthController::class, 'login']);

    Route::middleware('auth:sanctum')->prefix('v1')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::apiResource('blood-bags', BloodBagController::class);
        Route::get('/dashboard', [DashboardController::class, 'index']);
        Route::post('/temperature-logs', [TemperatureLogController::class, 'store']);
        Route::get('/temperature-logs', [TemperatureLogController::class, 'index']);
        Route::get('/refrigerators/{refrigerator}/temperature-logs', [TemperatureLogController::class, 'history']);
        Route::get('/refrigerators/{id}/risk-analysis', [RefrigeratorRiskAnalysisController::class, 'show']);
    });
    

});
