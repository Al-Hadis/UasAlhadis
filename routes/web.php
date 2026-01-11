<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\LandingController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\AdminController;

Route::get('/', [LandingController::class, 'index']);

Route::get('/register', [AuthController::class, 'register']);
Route::post('/register', [AuthController::class, 'store']);

Route::get('/login', [AuthController::class, 'login']);
Route::post('/login', [AuthController::class, 'authenticate']);

Route::get('/dashboard-siswa', [SiswaController::class, 'dashboard']);
Route::get('/form-pendaftaran', [SiswaController::class, 'form']);
Route::post('/form-pendaftaran', [SiswaController::class, 'simpan']);

Route::get('/upload-berkas', [SiswaController::class, 'uploadForm']);
Route::post('/upload-berkas', [SiswaController::class, 'uploadBerkas']);

Route::get('/dashboard-admin', [AdminController::class, 'dashboard']);
