<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\IntegrationTransferApiController;
use App\Http\Controllers\Api\IntegrationMappingApiController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('integration/v1')->middleware(['throttle:60,1', 'integration.key'])->group(function () {
    Route::get('/catalog', [IntegrationTransferApiController::class, 'catalog']);
    Route::post('/mappings', [IntegrationMappingApiController::class, 'store']);
    Route::post('/transfers', [IntegrationTransferApiController::class, 'store']);
    Route::patch('/transfers/{uuid}/status', [IntegrationTransferApiController::class, 'updateStatus']);
});
