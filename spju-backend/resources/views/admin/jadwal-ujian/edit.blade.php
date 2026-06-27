@extends('admin.layouts.app')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">
    <!-- Header -->
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Edit Jadwal Ujian</h1>
        <p class="text-slate-500 text-sm mt-1">Ubah form berikut untuk memperbarui data agenda jadwal ujian.</p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-slate-200/80 shadow-sm overflow-hidden"
         x-data="{
            jurusanId: '{{ old('jurusan_id', $jadwal->jurusan_id) }}',
            prodiId: '{{ old('prodi_id', $jadwal->prodi_id) }}',
            kelasId: '{{ old('kelas_id', $jadwal->kelas_id) }}',
            mataKuliahId: '{{ old('mata_kuliah_id', $jadwal->mata_kuliah_id) }}',
            allProdis: {{ $prodisJson }},
            allKelases: {{ $kelasesJson }},
            allMataKuliahs: {{ $mataKuliahsJson }},

            get filteredProdis() {
                return this.allProdis.filter(p => p.jurusan_id == this.jurusanId);
            },
            get filteredKelases() {
                return this.allKelases.filter(c => c.prodi_id == this.prodiId);
            },
            get filteredMataKuliahs() {
                return this.allMataKuliahs.filter(m => m.prodi_id == this.prodiId);
            }
         }">
        <form action="{{ route('jadwal-ujian.update', $jadwal->id) }}" method="POST" class="p-8 space-y-6">
            @csrf
            @method('PUT')

            <!-- Errors alert -->
            @if ($errors->any())
                <div class="bg-rose-50 border border-rose-100 text-rose-700 px-4 py-3.5 rounded-xl flex items-start space-x-3 text-sm">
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

            <!-- Cascade Section -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <!-- Jurusan Dropdown -->
                <div class="space-y-1.5">
                    <label for="jurusan_id" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jurusan</label>
                    <select name="jurusan_id" id="jurusan_id" x-model="jurusanId" @change="prodiId = ''; kelasId = ''; mataKuliahId = ''" required class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm">
                        <option value="">-- Pilih Jurusan --</option>
                        @foreach($jurusans as $jurusan)
                            <option value="{{ $jurusan->id }}">{{ $jurusan->nama_jurusan }} ({{ $jurusan->kode_jurusan }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Program Studi Dropdown -->
                <div class="space-y-1.5">
                    <label for="prodi_id" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Program Studi</label>
                    <select name="prodi_id" id="prodi_id" x-model="prodiId" @change="kelasId = ''; mataKuliahId = ''" required class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm" :disabled="!jurusanId">
                        <option value="">-- Pilih Program Studi --</option>
                        <template x-for="item in filteredProdis" :key="item.id">
                            <option :value="item.id" x-text="item.nama_prodi + ' (' + item.kode_prodi + ')'" :selected="item.id == prodiId"></option>
                        </template>
                    </select>
                </div>

                <!-- Kelas Dropdown -->
                <div class="space-y-1.5">
                    <label for="kelas_id" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Kelas</label>
                    <select name="kelas_id" id="kelas_id" x-model="kelasId" required class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm" :disabled="!prodiId">
                        <option value="">-- Pilih Kelas --</option>
                        <template x-for="item in filteredKelases" :key="item.id">
                            <option :value="item.id" x-text="item.nama_kelas + ' (' + item.angkatan + ')'" :selected="item.id == kelasId"></option>
                        </template>
                    </select>
                </div>

                <!-- Mata Kuliah Dropdown -->
                <div class="space-y-1.5">
                    <label for="mata_kuliah_id" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Mata Kuliah</label>
                    <select name="mata_kuliah_id" id="mata_kuliah_id" x-model="mataKuliahId" required class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm" :disabled="!prodiId">
                        <option value="">-- Pilih Mata Kuliah --</option>
                        <template x-for="item in filteredMataKuliahs" :key="item.id">
                            <option :value="item.id" x-text="item.nama_mk + ' (' + item.sks + ' SKS)'" :selected="item.id == mataKuliahId"></option>
                        </template>
                    </select>
                </div>
            </div>

            <!-- Exam Details Section -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 border-t border-slate-100 pt-5">
                <!-- Tanggal Ujian -->
                <div class="space-y-1.5">
                    <label for="tanggal_ujian" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Tanggal Ujian</label>
                    <input type="date" name="tanggal_ujian" id="tanggal_ujian" value="{{ old('tanggal_ujian', $jadwal->tanggal_ujian) }}" required class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm">
                </div>

                <!-- Jam Mulai -->
                <div class="space-y-1.5">
                    <label for="jam_mulai" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jam Mulai</label>
                    <input type="time" name="jam_mulai" id="jam_mulai" value="{{ old('jam_mulai', substr($jadwal->jam_mulai, 0, 5)) }}" required class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm">
                </div>

                <!-- Jam Selesai -->
                <div class="space-y-1.5">
                    <label for="jam_selesai" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jam Selesai</label>
                    <input type="time" name="jam_selesai" id="jam_selesai" value="{{ old('jam_selesai', substr($jadwal->jam_selesai, 0, 5)) }}" required class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm">
                </div>

                <!-- Ruangan -->
                <div class="space-y-1.5">
                    <label for="ruangan" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Ruangan</label>
                    <input type="text" name="ruangan" id="ruangan" value="{{ old('ruangan', $jadwal->ruangan) }}" required placeholder="E.g., RT-01, Lab Komputer 3" class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm">
                </div>

                <!-- Jenis Ujian -->
                <div class="space-y-1.5">
                    <label for="jenis_ujian" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Jenis Ujian</label>
                    <select name="jenis_ujian" id="jenis_ujian" required class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm">
                        <option value="UTS" {{ old('jenis_ujian', $jadwal->jenis_ujian) === 'UTS' ? 'selected' : '' }}>UTS</option>
                        <option value="UAS" {{ old('jenis_ujian', $jadwal->jenis_ujian) === 'UAS' ? 'selected' : '' }}>UAS</option>
                        <option value="Lainnya" {{ old('jenis_ujian', $jadwal->jenis_ujian) === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                </div>

                <!-- Dosen Pengampu -->
                <div class="space-y-1.5">
                    <label for="dosen_pengampu_id" class="text-xs font-semibold uppercase tracking-wider text-slate-500">Dosen Pengampu</label>
                    <select name="dosen_pengampu_id" id="dosen_pengampu_id" required class="w-full bg-slate-50 hover:bg-slate-100/50 focus:bg-white text-slate-900 border border-slate-200 focus:border-teal-500 focus:ring-1 focus:ring-teal-500 rounded-xl py-3 px-4 outline-none transition-all duration-200 text-sm">
                        <option value="">-- Pilih Dosen Pengampu --</option>
                        @foreach($dosens as $dosen)
                            <option value="{{ $dosen->id }}" {{ old('dosen_pengampu_id', $jadwal->dosen_pengampu_id) == $dosen->id ? 'selected' : '' }}>{{ $dosen->nama }}</option>
                        @endforeach
                    </select>
                </div>
            </div>

            <!-- Dosen Pengawas (Checkboxes) -->
            <div class="space-y-2 border-t border-slate-100 pt-5">
                <label class="text-xs font-semibold uppercase tracking-wider text-slate-500">Dosen Pengawas (Pilih Minimal 1)</label>
                <div class="border border-slate-200 rounded-xl p-4 bg-slate-50 max-h-52 overflow-y-auto grid grid-cols-1 md:grid-cols-2 gap-3">
                    @foreach($dosens as $dosen)
                        @php
                            $checked = is_array(old('pengawas_ids')) 
                                ? in_array($dosen->id, old('pengawas_ids'))
                                : $jadwal->pengawas->contains($dosen->id);
                        @endphp
                        <label class="flex items-center space-x-3 bg-white p-3 rounded-lg border border-slate-200 hover:border-teal-500 hover:bg-teal-50/10 cursor-pointer transition-all duration-150">
                            <input type="checkbox" name="pengawas_ids[]" value="{{ $dosen->id }}" 
                                   {{ $checked ? 'checked' : '' }}
                                   class="w-4 h-4 text-teal-600 border-slate-300 rounded focus:ring-teal-500">
                            <div class="text-xs font-medium text-slate-700">
                                <div>{{ $dosen->nama }}</div>
                                <div class="text-[10px] text-slate-400 font-semibold uppercase mt-0.5">NIDN: {{ $dosen->nidn }}</div>
                            </div>
                        </label>
                    @endforeach
                </div>
            </div>

            <!-- Form Actions -->
            <div class="flex items-center justify-end space-x-3 pt-4 border-t border-slate-100">
                <a href="{{ route('jadwal-ujian.index') }}" class="bg-slate-50 hover:bg-slate-100 text-slate-600 font-semibold py-2.5 px-5 rounded-xl border border-slate-200 transition-all duration-200 text-sm">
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
