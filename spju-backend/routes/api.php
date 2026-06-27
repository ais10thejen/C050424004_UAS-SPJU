<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\MahasiswaController;
use App\Http\Controllers\Api\DosenController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider or the application bootstrap
| configuration.
|
*/

// Authentication
Route::post('/auth/login', [AuthController::class, 'login']);

// Authenticated Routes
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Student Group
    Route::middleware('api.mahasiswa')->prefix('mahasiswa')->group(function () {
        Route::get('/profil', [MahasiswaController::class, 'profil']);
        Route::get('/jadwal-ujian', [MahasiswaController::class, 'jadwalUjian']);
        Route::get('/jadwal-ujian/{id}', [MahasiswaController::class, 'detailJadwal']);
        Route::get('/notifikasi', [MahasiswaController::class, 'notifikasi']);
        Route::patch('/notifikasi/{id}/read', [MahasiswaController::class, 'readNotifikasi']);
        Route::get('/notifikasi/unread-count', [MahasiswaController::class, 'unreadCount']);
    });

    // Lecturer Group
    Route::middleware('api.dosen')->prefix('dosen')->group(function () {
        Route::get('/profil', [DosenController::class, 'profil']);
        Route::get('/jadwal-mengajar', [DosenController::class, 'jadwalMengajar']);
        Route::get('/jadwal-mengawas', [DosenController::class, 'jadwalMengawas']);
        Route::get('/jadwal/{id}', [DosenController::class, 'detailJadwal']);
        Route::get('/notifikasi', [DosenController::class, 'notifikasi']);
        Route::patch('/notifikasi/{id}/read', [DosenController::class, 'readNotifikasi']);
        Route::get('/notifikasi/unread-count', [DosenController::class, 'unreadCount']);
    });
});
