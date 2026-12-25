<?php

// File ini taruh di: routes/api.php
// (file ini belum ada di repo kamu, jadi ini file baru)
//
// URI-nya sengaja dibikin berupa "noun" (/dosen, /dosen/{nidn}),
// bukan "verb" kayak /getDosen, sesuai prinsip REST yang ada di
// slide "Resource dan URI".

use App\Http\Controllers\Api\DosenController;
use Illuminate\Support\Facades\Route;

// GET    /api/dosen          -> index()   -> ambil semua dosen
// GET    /api/dosen/{nidn}   -> show()    -> ambil satu dosen
// POST   /api/dosen          -> store()   -> tambah dosen baru
// PUT    /api/dosen/{nidn}   -> update()  -> update dosen
// DELETE /api/dosen/{nidn}   -> destroy() -> hapus dosen
Route::get('/dosen', [DosenController::class, 'index']);
Route::get('/dosen/{nidn}', [DosenController::class, 'show']);
Route::post('/dosen', [DosenController::class, 'store']);
Route::put('/dosen/{nidn}', [DosenController::class, 'update']);
Route::delete('/dosen/{nidn}', [DosenController::class, 'destroy']);