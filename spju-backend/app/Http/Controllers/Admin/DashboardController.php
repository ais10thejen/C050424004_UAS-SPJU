<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use App\Models\Dosen;
use App\Models\JadwalUjian;

class DashboardController extends Controller
{
    /**
     * Display the admin dashboard with statistics.
     */
    public function index()
    {
        $totalMahasiswa = Mahasiswa::count();
        $totalDosen = Dosen::count();
        $totalJadwalUjianMendatang = JadwalUjian::where('tanggal_ujian', '>=', now()->toDateString())->count();

        return view('admin.dashboard', compact('totalMahasiswa', 'totalDosen', 'totalJadwalUjianMendatang'));
    }
}
