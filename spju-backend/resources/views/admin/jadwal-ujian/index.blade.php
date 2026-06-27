@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-4 md:space-y-0">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Jadwal Ujian</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola data jadwal pelaksanaan ujian (UTS, UAS, dll.) beserta pengawas dan peserta.</p>
        </div>
        <a href="{{ route('jadwal-ujian.create') }}" class="bg-teal-500 hover:bg-teal-600 text-white font-semibold py-2.5 px-5 rounded-xl shadow-md shadow-teal-500/10 hover:shadow-teal-600/20 border border-teal-600/10 transition-all duration-200 text-sm flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>Tambah Jadwal</span>
        </a>
    </div>

    <!-- Alert Success / Error -->
    @if(session('success'))
        <div class="bg-emerald-50 border border-emerald-100 text-emerald-700 px-4 py-3.5 rounded-xl flex items-center space-x-3 text-sm transition-all duration-200">
            <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if(session('error'))
        <div class="bg-rose-50 border border-rose-100 text-rose-700 px-4 py-3.5 rounded-xl flex items-center space-x-3 text-sm transition-all duration-200">
            <svg class="w-5 h-5 text-rose-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- Table Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200/80">
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Mata Kuliah</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Kelas</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Tanggal</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Waktu</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Ruangan</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Jenis</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Dosen Pengampu</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($jadwals as $jadwal)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                            <td class="py-4 px-6 text-sm font-semibold text-slate-900">
                                <div>{{ $jadwal->mataKuliah->nama_mk ?? '-' }}</div>
                                <div class="text-xs text-slate-400 font-medium uppercase tracking-wider mt-0.5">{{ $jadwal->mataKuliah->kode_mk ?? '-' }}</div>
                            </td>
                            <td class="py-4 px-6 text-sm font-semibold text-slate-900">
                                <span class="bg-teal-50 text-teal-700 px-2.5 py-1 rounded-lg border border-teal-150 text-xs font-bold">{{ $jadwal->kelas->nama_kelas ?? '-' }}</span>
                            </td>
                            <td class="py-4 px-6 text-sm text-slate-600 font-semibold">
                                {{ \Carbon\Carbon::parse($jadwal->tanggal_ujian)->translatedFormat('d M Y') }}
                            </td>
                            <td class="py-4 px-6 text-sm text-slate-500 font-semibold">
                                {{ substr($jadwal->jam_mulai, 0, 5) }} - {{ substr($jadwal->jam_selesai, 0, 5) }} WIB
                            </td>
                            <td class="py-4 px-6 text-sm text-slate-600 font-bold">
                                <span class="bg-slate-100 text-slate-700 px-2 py-0.5 rounded border border-slate-200 text-xs">{{ $jadwal->ruangan }}</span>
                            </td>
                            <td class="py-4 px-6 text-sm font-semibold">
                                @if($jadwal->jenis_ujian === 'UTS')
                                    <span class="bg-indigo-50 text-indigo-700 px-2 py-0.5 rounded border border-indigo-150 text-xs">{{ $jadwal->jenis_ujian }}</span>
                                @elseif($jadwal->jenis_ujian === 'UAS')
                                    <span class="bg-emerald-50 text-emerald-700 px-2 py-0.5 rounded border border-emerald-150 text-xs">{{ $jadwal->jenis_ujian }}</span>
                                @else
                                    <span class="bg-slate-50 text-slate-700 px-2 py-0.5 rounded border border-slate-200 text-xs">{{ $jadwal->jenis_ujian }}</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-sm text-slate-500 font-medium">
                                {{ $jadwal->dosenPengampu->nama ?? '-' }}
                            </td>
                            <td class="py-4 px-6 text-sm text-right space-x-1 whitespace-nowrap">
                                <!-- Detail / Peserta -->
                                <a href="{{ route('jadwal-ujian.peserta', $jadwal->id) }}" class="inline-flex items-center space-x-1 bg-teal-50 hover:bg-teal-100 text-teal-600 hover:text-teal-700 border border-teal-100 px-2.5 py-1.5 rounded-lg transition-all duration-200 font-semibold text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    <span>Peserta</span>
                                </a>
                                <!-- Edit -->
                                <a href="{{ route('jadwal-ujian.edit', $jadwal->id) }}" class="inline-flex items-center space-x-1 bg-amber-50 hover:bg-amber-100 text-amber-600 hover:text-amber-700 border border-amber-100 px-2.5 py-1.5 rounded-lg transition-all duration-200 font-semibold text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    <span>Edit</span>
                                </a>
                                <!-- Delete -->
                                <form action="{{ route('jadwal-ujian.destroy', $jadwal->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus jadwal ujian ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center space-x-1 bg-rose-50 hover:bg-rose-100 text-rose-600 hover:text-rose-700 border border-rose-100 px-2.5 py-1.5 rounded-lg transition-all duration-200 font-semibold text-xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="py-8 px-6 text-center text-sm text-slate-400">Belum ada jadwal ujian terencana.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
