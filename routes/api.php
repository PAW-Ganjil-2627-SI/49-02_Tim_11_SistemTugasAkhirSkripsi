<?php

use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\TopikController;
use App\Http\Middleware\BasicAuthOnce;
use Illuminate\Support\Facades\Route;

Route::middleware([BasicAuthOnce::class, 'throttle:60,1'])->name('api.')->group(function () {

    Route::apiResource('mahasiswa', MahasiswaController::class)->only(['index', 'show']);
    Route::apiResource('topik', TopikController::class)->only(['index', 'show']);

    Route::middleware('role:admin')->group(function () {
        Route::apiResource('mahasiswa', MahasiswaController::class)->except(['index', 'show']);
        Route::apiResource('topik', TopikController::class)->except(['index', 'show']);
    });
});
