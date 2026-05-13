<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MahasiswaController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/mahasiswa',
[MahasiswaController::class, 'index']);

Route::get('/mahasiswa/create',
[MahasiswaController::class, 'create']);

Route::post('/mahasiswa',
[MahasiswaController::class, 'store']);

Route::get('/mahasiswa/{id}',
[MahasiswaController::class, 'show']);

Route::get('/mahasiswa/{id}/edit',
[MahasiswaController::class, 'edit']);

Route::put('/mahasiswa/{id}',
[MahasiswaController::class, 'update']);

Route::delete('/mahasiswa/{id}',
[MahasiswaController::class, 'destroy']);