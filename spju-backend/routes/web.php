<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login']);

Route::middleware('admin.auth')->group(function () {
    Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');
    Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

    Route::resource('/admin/jurusan', \App\Http\Controllers\Admin\JurusanController::class);
    Route::resource('/admin/program-studi', \App\Http\Controllers\Admin\ProgramStudiController::class);
    Route::resource('/admin/kelas', \App\Http\Controllers\Admin\KelasController::class);
    Route::resource('/admin/mata-kuliah', \App\Http\Controllers\Admin\MataKuliahController::class);
    Route::resource('/admin/dosen', \App\Http\Controllers\Admin\DosenController::class);
    Route::post('/admin/mahasiswa/import', [\App\Http\Controllers\Admin\MahasiswaController::class, 'importExcel'])->name('mahasiswa.import');
    Route::resource('/admin/mahasiswa', \App\Http\Controllers\Admin\MahasiswaController::class);

    Route::get('/admin/jadwal-ujian/{id}/peserta', [\App\Http\Controllers\Admin\JadwalUjianController::class, 'peserta'])->name('jadwal-ujian.peserta');
    Route::resource('/admin/jadwal-ujian', \App\Http\Controllers\Admin\JadwalUjianController::class);
});
