<?php

use App\Http\Controllers\Api\ClientController;
use App\Http\Controllers\Api\DocumentController;
use App\Http\Controllers\Api\DossierController;
use App\Http\Controllers\Auth\ApiAuthController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes - consommées par l'application mobile Flutter (agents terrain)
|--------------------------------------------------------------------------
*/

Route::post('/login', [ApiAuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', [ApiAuthController::class, 'logout']);
    Route::get('/me', [ApiAuthController::class, 'me']);

    Route::apiResource('dossiers', DossierController::class)->except(['destroy']);
    Route::post('/dossiers/{dossier}/documents', [DocumentController::class, 'store']);
    Route::delete('/dossiers/{dossier}/documents/{document}', [DocumentController::class, 'destroy']);

    Route::get('/clients', [ClientController::class, 'index']);
});
