@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex items-center justify-between">
        <div>
            <a href="{{ route('jadwal-ujian.index') }}" class="inline-flex items-center space-x-2 text-slate-500 hover:text-slate-700 text-sm font-semibold mb-2 group">
                <svg class="w-4 h-4 transform group-hover:-translate-x-0.5 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path></svg>
                <span>Kembali ke Jadwal Ujian</span>
            </a>
            <h1 class="text-2xl font-bold text-slate-900">Daftar Peserta Ujian</h1>
            <p class="text-slate-500 text-sm mt-1">Daftar mahasiswa yang terdaftar dan status notifikasi untuk ujian berikut.</p>
        </div>
    </div>

    <!-- Exam Details Info Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 p-6 shadow-sm grid grid-cols-1 md:grid-cols-4 gap-6">
        <div class="space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Mata Kuliah</span>
            <p class="text-sm font-bold text-slate-900">{{ $jadwal->mataKuliah->nama_mk ?? '-' }}</p>
            <p class="text-xs text-slate-500 font-medium uppercase tracking-wider">{{ $jadwal->mataKuliah->kode_mk ?? '-' }} ({{ $jadwal->mataKuliah->sks ?? 0 }} SKS)</p>
        </div>
        <div class="space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Kelas & Ruangan</span>
            <p class="text-sm font-bold text-slate-900">{{ $jadwal->kelas->nama_kelas ?? '-' }}</p>
            <p class="text-xs text-slate-500 font-medium">Ruangan: <span class="font-bold text-slate-700">{{ $jadwal->ruangan }}</span></p>
        </div>
        <div class="space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Tanggal & Waktu</span>
            <p class="text-sm font-bold text-slate-900">{{ \Carbon\Carbon::parse($jadwal->tanggal_ujian)->translatedFormat('d M Y') }}</p>
            <p class="text-xs text-slate-500 font-semibold">{{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB</p>
        </div>
        <div class="space-y-1">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Dosen Pengampu</span>
            <p class="text-sm font-bold text-slate-900">{{ $jadwal->dosenPengampu->nama ?? '-' }}</p>
            <p class="text-xs text-slate-500 font-semibold uppercase tracking-wider">NIDN: {{ $jadwal->dosenPengampu->nidn ?? '-' }}</p>
        </div>
    </div>

    <!-- Participants Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="px-6 py-5 border-b border-slate-100 flex items-center justify-between">
            <h3 class="font-bold text-slate-900 text-sm">Peserta Aktif ({{ $pesertas->count() }} Mahasiswa)</h3>
        </div>
        
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80">
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">No</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">NIM</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Mahasiswa</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Email</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Status Notifikasi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($pesertas as $index => $mhs)
                        @php
                            $notif = $mhs->notifikasi->first();
                            $status = $notif ? $notif->status : 'belum';
                        @endphp
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                            <td class="py-4 px-6 text-sm text-slate-600 font-medium">{{ $index + 1 }}</td>
                            <td class="py-4 px-6 text-sm font-semibold text-slate-900">
                                <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg border border-slate-200 text-xs uppercase">{{ $mhs->nim }}</span>
                            </td>
                            <td class="py-4 px-6 text-sm text-slate-900 font-semibold">{{ $mhs->nama }}</td>
                            <td class="py-4 px-6 text-sm text-slate-500 font-medium">{{ $mhs->email }}</td>
                            <td class="py-4 px-6 text-sm font-semibold">
                                @if($status === 'dibaca')
                                    <span class="bg-emerald-50 text-emerald-700 px-2.5 py-1 rounded-full border border-emerald-150 text-xs font-bold inline-flex items-center space-x-1">
                                        <span class="w-1.5 h-1.5 bg-emerald-500 rounded-full"></span>
                                        <span>Dibaca</span>
                                    </span>
                                @elseif($status === 'terkirim')
                                    <span class="bg-blue-50 text-blue-700 px-2.5 py-1 rounded-full border border-blue-150 text-xs font-bold inline-flex items-center space-x-1">
                                        <span class="w-1.5 h-1.5 bg-blue-500 rounded-full animate-pulse"></span>
                                        <span>Terkirim</span>
                                    </span>
                                @else
                                    <span class="bg-slate-50 text-slate-500 px-2.5 py-1 rounded-full border border-slate-200 text-xs font-bold inline-flex items-center space-x-1">
                                        <span class="w-1.5 h-1.5 bg-slate-300 rounded-full"></span>
                                        <span>Belum</span>
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="py-8 px-6 text-center text-sm text-slate-400">Belum ada mahasiswa terdaftar untuk kelas ini.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
