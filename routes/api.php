<?php

use App\Http\Controllers\Api\FasilitasRuangApiController;
use App\Http\Controllers\Api\MasterRuangApiController;
use App\Http\Controllers\Api\NomorGedungApiController;
use Illuminate\Support\Facades\Route;

Route::apiResource('ruang', MasterRuangApiController::class)
    ->names('api.ruang');

Route::apiResource('gedung', NomorGedungApiController::class)
    ->names('api.gedung');

Route::apiResource('fasilitas', FasilitasRuangApiController::class)
    ->parameters(['fasilitas' => 'fasilitas'])
    ->names('api.fasilitas');
