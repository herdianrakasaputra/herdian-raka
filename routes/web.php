<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SiswaController;


Route::get("/", function () {
    return view("welcome");
});

route:: get('/siswa', [SiswaController::class, 'index']);
route:: get('/siswa/tambah', [SiswaController::class, 'create']);
