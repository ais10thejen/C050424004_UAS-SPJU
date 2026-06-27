@extends('admin.layouts.app')

@section('content')
<div class="space-y-8">
    <!-- Welcome Panel -->
    <div class="bg-linear-to-r from-teal-50/70 to-emerald-50/50 border border-teal-100/80 rounded-3xl p-8 shadow-sm flex flex-col md:flex-row justify-between items-start md:items-center space-y-4 md:space-y-0">
        <div>
            <h1 class="text-3xl font-extrabold tracking-tight text-teal-950">Selamat Datang Kembali!</h1>
            <p class="text-teal-800/90 text-sm mt-1.5 max-w-md">Di Panel Administrator SPJU (Sistem Penjadwalan Ujian). Kelola data akademik dan pantau jadwal ujian dengan mudah.</p>
        </div>
        <div class="bg-teal-100/50 border border-teal-200/60 px-5 py-3 rounded-2xl text-teal-800 text-sm font-semibold flex items-center space-x-2">
            <span class="w-2.5 h-2.5 bg-emerald-500 rounded-full animate-pulse"></span>
            <span>Sistem Terhubung</span>
        </div>
    </div>

    <!-- Stats Grid -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Stat Card: Mahasiswa -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex items-center justify-between hover:shadow-md transition-all duration-300">
            <div class="space-y-2">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Mahasiswa</p>
                <h3 class="text-4xl font-extrabold text-slate-900 tracking-tight">{{ $totalMahasiswa }}</h3>
                <p class="text-xs text-slate-500 flex items-center space-x-1">
                    <span class="text-teal-500 font-semibold">Aktif</span>
                    <span>di seluruh program studi</span>
                </p>
            </div>
            <div class="w-14 h-14 bg-teal-50 rounded-2xl flex items-center justify-center text-teal-500 shadow-inner">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
            </div>
        </div>

        <!-- Stat Card: Dosen -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex items-center justify-between hover:shadow-md transition-all duration-300">
            <div class="space-y-2">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Total Dosen</p>
                <h3 class="text-4xl font-extrabold text-slate-900 tracking-tight">{{ $totalDosen }}</h3>
                <p class="text-xs text-slate-500 flex items-center space-x-1">
                    <span class="text-indigo-500 font-semibold">Pengampu</span>
                    <span>& pengawas aktif</span>
                </p>
            </div>
            <div class="w-14 h-14 bg-indigo-50 rounded-2xl flex items-center justify-center text-indigo-500 shadow-inner">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5zm0 0l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14zm-4 6v-7.5l4-2.222"></path></svg>
            </div>
        </div>

        <!-- Stat Card: Jadwal Ujian Mendatang -->
        <div class="bg-white rounded-2xl p-6 border border-slate-200/80 shadow-sm flex items-center justify-between hover:shadow-md transition-all duration-300">
            <div class="space-y-2">
                <p class="text-xs font-semibold text-slate-400 uppercase tracking-wider">Jadwal Ujian Mendatang</p>
                <h3 class="text-4xl font-extrabold text-slate-900 tracking-tight">{{ $totalJadwalUjianMendatang }}</h3>
                <p class="text-xs text-slate-500 flex items-center space-x-1">
                    <span class="text-amber-500 font-semibold">Terjadwal</span>
                    <span>hari ini & selanjutnya</span>
                </p>
            </div>
            <div class="w-14 h-14 bg-amber-50 rounded-2xl flex items-center justify-center text-amber-500 shadow-inner">
                <svg class="w-7 h-7" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Quick Info Section -->
    <div class="bg-white rounded-3xl p-8 border border-slate-200/80 shadow-sm">
        <h2 class="text-xl font-bold text-slate-900 mb-4">Informasi Sistem</h2>
        <div class="prose prose-slate max-w-none text-slate-600 text-sm leading-relaxed space-y-4">
            <p>Sistem ini dirancang khusus untuk mengelola penjadwalan ujian di lingkungan program studi. Anda dapat memantau status notifikasi ujian yang dikirimkan ke mahasiswa dan dosen pengawas, serta melacak jalannya reminder log.</p>
            <p>Silakan gunakan menu navigasi di sebelah kiri untuk mengelola master data seperti <strong>Jurusan</strong>, <strong>Program Studi</strong>, <strong>Kelas</strong>, <strong>Mata Kuliah</strong>, <strong>Dosen</strong>, dan <strong>Mahasiswa</strong>, atau membuat dan memvalidasi agenda pada menu <strong>Jadwal Ujian</strong>.</p>
        </div>
    </div>
</div>
@endsection
