<?php

use App\Http\Controllers\LicencaController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/licencas', [LicencaController::class, 'index']);
    Route::post('/licencas', [LicencaController::class, 'store']);
    Route::put('/licencas/{id}', [LicencaController::class, 'update']);
});
