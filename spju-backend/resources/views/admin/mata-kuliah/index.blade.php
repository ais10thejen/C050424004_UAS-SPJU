@extends('admin.layouts.app')

@section('content')
<div class="space-y-6">
    <!-- Header -->
    <div class="flex flex-col md:flex-row justify-between items-start md:items-center space-y-4 md:space-y-0">
        <div>
            <h1 class="text-2xl font-bold text-slate-900">Daftar Mata Kuliah</h1>
            <p class="text-slate-500 text-sm mt-1">Kelola data seluruh mata kuliah yang terdaftar di sistem.</p>
        </div>
        <a href="{{ route('mata-kuliah.create') }}" class="bg-teal-500 hover:bg-teal-600 text-white font-semibold py-2.5 px-5 rounded-xl shadow-md shadow-teal-500/10 hover:shadow-teal-600/20 border border-teal-600/10 transition-all duration-200 text-sm flex items-center space-x-2">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
            <span>Tambah Mata Kuliah</span>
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
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">No</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Kode MK</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Nama Mata Kuliah</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">SKS</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider">Program Studi</th>
                        <th class="py-4 px-6 text-xs font-semibold text-slate-500 uppercase tracking-wider text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($matakuliahs as $index => $mk)
                        <tr class="hover:bg-slate-50/50 transition-colors duration-150">
                            <td class="py-4 px-6 text-sm text-slate-600 font-medium">{{ $index + 1 }}</td>
                            <td class="py-4 px-6 text-sm font-semibold text-slate-900">
                                <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg border border-slate-200 text-xs uppercase">{{ $mk->kode_mk }}</span>
                            </td>
                            <td class="py-4 px-6 text-sm text-slate-600 font-medium">{{ $mk->nama_mk }}</td>
                            <td class="py-4 px-6 text-sm font-semibold text-slate-900">
                                <span class="bg-teal-50 text-teal-700 px-2.5 py-0.5 rounded-full border border-teal-150 text-xs font-bold">{{ $mk->sks }} SKS</span>
                            </td>
                            <td class="py-4 px-6 text-sm text-slate-500 font-medium">{{ $mk->programStudi->nama_prodi ?? '-' }}</td>
                            <td class="py-4 px-6 text-sm text-right space-x-2">
                                <a href="{{ route('mata-kuliah.edit', $mk->id) }}" class="inline-flex items-center space-x-1.5 bg-amber-50 hover:bg-amber-100 text-amber-600 hover:text-amber-700 border border-amber-100 px-3 py-1.5 rounded-lg transition-all duration-200 font-semibold text-xs">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                    <span>Edit</span>
                                </a>
                                <form action="{{ route('mata-kuliah.destroy', $mk->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus mata kuliah ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center space-x-1.5 bg-rose-50 hover:bg-rose-100 text-rose-600 hover:text-rose-700 border border-rose-100 px-3 py-1.5 rounded-lg transition-all duration-200 font-semibold text-xs">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
                                        <span>Hapus</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-8 px-6 text-center text-sm text-slate-400">Belum ada data mata kuliah.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
