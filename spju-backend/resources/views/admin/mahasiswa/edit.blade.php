@extends('admin.layouts.app')

@section('content')
<div class="max-w-2xl mx-auto space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Edit Mahasiswa</h1>
        <p class="text-slate-500 text-sm mt-1">Ubah form berikut untuk memperbarui data mahasiswa.</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden" 
         x-data="{ 
            prodiId: '{{ old('prodi_id', $mahasiswa->prodi_id) }}', 
            kelasId: '{{ old('kelas_id', $mahasiswa->kelas_id) }}', 
            allClasses: {{ $kelasJson }},
            get filteredClasses() {
                return this.allClasses.filter(c => c.prodi_id == this.prodiId);
            }
         }">
        <form action="{{ route('mahasiswa.update', $mahasiswa->id) }}" method="POST" class="p-8 space-y-5">
            @csrf
            @method('PUT')

            <!-- Errors alert -->
            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-100 text-rose-700 px-4 py-3 rounded-xl flex items-start space-x-3 text-sm">
                    <svg class="w-5 h-5 text-rose-500 flex-shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    <div>
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
            @endif

            <!-- NIM -->
            <div class="space-y-1.5">
                <label for="nim" class="text-xs font-semibold uppercase tracking-wider text-slate-500">NIM</label>
                <input type="text" name="nim" id="nim" value="{{ old('nim', $mahasiswa->nim) }}" required placeholder="E.g., 2241720001" class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm">
            </div>

            <!-- Nama -->
            <div class="space-y-1.5">
                <label for="nama" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nama Lengkap</label>
                <input type="text" name="nama" id="nama" value="{{ old('nama', $mahasiswa->nama) }}" required placeholder="E.g., John Doe" class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm">
            </div>

            <!-- Email -->
            <div class="space-y-1.5">
                <label for="email" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Alamat Email</label>
                <input type="email" name="email" id="email" value="{{ old('email', $mahasiswa->email) }}" required placeholder="E.g., john.doe@student.spju.ac.id" class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm">
            </div>

            <!-- No HP -->
            <div class="space-y-1.5">
                <label for="no_hp" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Nomor HP</label>
                <input type="text" name="no_hp" id="no_hp" value="{{ old('no_hp', $mahasiswa->no_hp) }}" placeholder="E.g., 081234567890" class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-950 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm">
            </div>

            <!-- Program Studi Dropdown -->
            <div class="space-y-1.5">
                <label for="prodi_id" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Program Studi</label>
                <select name="prodi_id" id="prodi_id" x-model="prodiId" @change="kelasId = ''" required class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm">
                    <option value="">-- Pilih Program Studi --</option>
                    @foreach($prodis as $prodi)
                        <option value="{{ $prodi->id }}">{{ $prodi->nama_prodi }} ({{ $prodi->kode_prodi }})</option>
                    @endforeach
                </select>
            </div>

            <!-- Kelas Dropdown (Filtered by Prodi via Alpine) -->
            <div class="space-y-1.5">
                <label for="kelas_id" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kelas</label>
                <select name="kelas_id" id="kelas_id" x-model="kelasId" required class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm" :disabled="!prodiId">
                    <option value="">-- Pilih Kelas --</option>
                    <template x-for="item in filteredClasses" :key="item.id">
                        <option :value="item.id" x-text="item.nama_kelas + ' (' + item.angkatan + ')'" :selected="item.id == kelasId"></option>
                    </template>
                </select>
            </div>

            <!-- Password -->
            <div class="space-y-1.5">
                <div class="flex justify-between items-center">
                    <label for="password" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kata Sandi Baru</label>
                    <span class="text-[10px] text-slate-400 font-semibold">* Kosongkan jika tidak ingin mengubah password</span>
                </div>
                <input type="password" name="password" id="password" placeholder="Minimal 6 karakter" class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm">
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('mahasiswa.index') }}" class="bg-slate-50 hover:bg-slate-100 text-slate-600 font-semibold py-2.5 px-5 rounded-xl border border-slate-200 transition-all duration-200 text-sm">
                    Batal
                </a>
                <button type="submit" class="bg-teal-500 hover:bg-teal-600 text-white font-semibold py-2.5 px-5 rounded-xl shadow-lg shadow-teal-500/20 hover:shadow-teal-600/30 border border-teal-600/10 transition-all duration-250 text-sm flex items-center space-x-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7H5a2 2 0 00-2 2v9a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-3m-1 4l-3 3m0 0l-3-3m3 3V4"></path></svg>
                    <span>Simpan Perubahan</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
