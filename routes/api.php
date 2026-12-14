<?php

use App\Http\Controllers\Api\MesinApiController;
use Illuminate\Support\Facades\Route;

Route::middleware(['web', 'auth'])->group(function () {
    Route::apiResource('mesins', MesinApiController::class)
        ->only(['index', 'show'])
        ->names('api.mesins')
        ->middleware('role:admin,pekerja');

    Route::apiResource('mesins', MesinApiController::class)
        ->only(['store', 'update', 'destroy'])
        ->names('api.mesins')
        ->middleware('role:admin');
});

// endpoint /api/services