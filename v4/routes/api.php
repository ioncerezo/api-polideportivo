<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use App\Http\Controllers\ActividadController;
use App\Http\Controllers\ProfesorGatewayController;

Route::prefix('activities')->group(function () {
    Route::get('/', [ActividadController::class, 'index']);
    Route::get('/{id}', [ActividadController::class, 'show']);
    Route::post('/', [ActividadController::class, 'store']);
    Route::put('/{id}', [ActividadController::class, 'update']);
    Route::delete('/{id}', [ActividadController::class, 'destroy']);
});

Route::prefix('profesores')->group(function () {
    Route::get('/', [ProfesorGatewayController::class, 'index']);
    Route::get('/{id}', [ProfesorGatewayController::class, 'show']);
    Route::post('/', [ProfesorGatewayController::class, 'store']);
    Route::put('/{id}', [ProfesorGatewayController::class, 'update']);
    Route::delete('/{id}', [ProfesorGatewayController::class, 'destroy']);
});

Route::fallback(function (Request $request) {
    return response()->json([
        'status' => 'error',
        'code' => 404,
        'message' => 'Ruta de API no encontrada: ' . $request->getRequestUri()
    ], 404);
});