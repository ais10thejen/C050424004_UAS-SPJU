<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\JadwalUjian;
use App\Models\Jurusan;
use App\Models\ProgramStudi;
use App\Models\Kelas;
use App\Models\MataKuliah;
use App\Models\Dosen;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;

class JadwalUjianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jadwals = JadwalUjian::with(['mataKuliah', 'kelas', 'dosenPengampu'])
            ->orderBy('tanggal_ujian', 'asc')
            ->get();

        return view('admin.jadwal-ujian.index', compact('jadwals'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jurusans = Jurusan::all();
        $prodisJson = ProgramStudi::all()->toJson();
        $kelasesJson = Kelas::all()->toJson();
        $mataKuliahsJson = MataKuliah::all()->toJson();
        $dosens = Dosen::all();

        return view('admin.jadwal-ujian.create', compact('jurusans', 'prodisJson', 'kelasesJson', 'mataKuliahsJson', 'dosens'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jurusan_id' => ['required', 'exists:jurusan,id'],
            'prodi_id' => ['required', 'exists:program_studi,id'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'mata_kuliah_id' => ['required', 'exists:mata_kuliah,id'],
            'tanggal_ujian' => ['required', 'date'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required', 'after:jam_mulai'],
            'ruangan' => ['required', 'string', 'max:100'],
            'jenis_ujian' => ['required', 'in:UTS,UAS,Lainnya'],
            'dosen_pengampu_id' => ['required', 'exists:dosen,id'],
            'pengawas_ids' => ['required', 'array', 'min:1'],
            'pengawas_ids.*' => ['exists:dosen,id'],
        ]);

        // Validate scheduling conflict: same room or same class at overlapping times on same day
        $conflict = JadwalUjian::where('tanggal_ujian', $validated['tanggal_ujian'])
            ->where(function ($query) use ($validated) {
                $query->where(function ($q) use ($validated) {
                    $q->where('ruangan', $validated['ruangan'])
                      ->where('jam_mulai', '<', $validated['jam_selesai'])
                      ->where('jam_selesai', '>', $validated['jam_mulai']);
                })
                ->orWhere(function ($q) use ($validated) {
                    $q->where('kelas_id', $validated['kelas_id'])
                      ->where('jam_mulai', '<', $validated['jam_selesai'])
                      ->where('jam_selesai', '>', $validated['jam_mulai']);
                });
            })
            ->first();

        if ($conflict) {
            $message = $conflict->ruangan === $validated['ruangan']
                ? "Ruangan '{$validated['ruangan']}' sudah digunakan untuk ujian lain pada jam tersebut."
                : "Kelas ini sudah memiliki agenda ujian lain pada jam tersebut.";
            return back()->withErrors(['tanggal_ujian' => $message])->withInput();
        }

        $data = $request->only([
            'mata_kuliah_id', 'dosen_pengampu_id', 'kelas_id', 'prodi_id', 'jurusan_id',
            'tanggal_ujian', 'jam_mulai', 'jam_selesai', 'ruangan', 'jenis_ujian'
        ]);
        $data['created_by'] = auth()->id();

        $jadwal = JadwalUjian::create($data);

        // Sync Dosen Pengawas
        $jadwal->pengawas()->sync($validated['pengawas_ids']);

        // Auto-enroll all active students in the selected class as participants
        $mahasiswaIds = Mahasiswa::where('kelas_id', $validated['kelas_id'])->pluck('id');
        $jadwal->peserta()->sync($mahasiswaIds);

        return redirect()->route('jadwal-ujian.index')->with('success', 'Jadwal ujian berhasil ditambahkan.');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $jadwal = JadwalUjian::with('pengawas')->findOrFail($id);
        $jurusans = Jurusan::all();
        $prodisJson = ProgramStudi::all()->toJson();
        $kelasesJson = Kelas::all()->toJson();
        $mataKuliahsJson = MataKuliah::all()->toJson();
        $dosens = Dosen::all();

        return view('admin.jadwal-ujian.edit', compact('jadwal', 'jurusans', 'prodisJson', 'kelasesJson', 'mataKuliahsJson', 'dosens'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $jadwal = JadwalUjian::findOrFail($id);

        $validated = $request->validate([
            'jurusan_id' => ['required', 'exists:jurusan,id'],
            'prodi_id' => ['required', 'exists:program_studi,id'],
            'kelas_id' => ['required', 'exists:kelas,id'],
            'mata_kuliah_id' => ['required', 'exists:mata_kuliah,id'],
            'tanggal_ujian' => ['required', 'date'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required', 'after:jam_mulai'],
            'ruangan' => ['required', 'string', 'max:100'],
            'jenis_ujian' => ['required', 'in:UTS,UAS,Lainnya'],
            'dosen_pengampu_id' => ['required', 'exists:dosen,id'],
            'pengawas_ids' => ['required', 'array', 'min:1'],
            'pengawas_ids.*' => ['exists:dosen,id'],
        ]);

        // Validate conflict (excluding current record)
        $conflict = JadwalUjian::where('id', '!=', $jadwal->id)
            ->where('tanggal_ujian', $validated['tanggal_ujian'])
            ->where(function ($query) use ($validated) {
                $query->where(function ($q) use ($validated) {
                    $q->where('ruangan', $validated['ruangan'])
                      ->where('jam_mulai', '<', $validated['jam_selesai'])
                      ->where('jam_selesai', '>', $validated['jam_mulai']);
                })
                ->orWhere(function ($q) use ($validated) {
                    $q->where('kelas_id', $validated['kelas_id'])
                      ->where('jam_mulai', '<', $validated['jam_selesai'])
                      ->where('jam_selesai', '>', $validated['jam_mulai']);
                });
            })
            ->first();

        if ($conflict) {
            $message = $conflict->ruangan === $validated['ruangan']
                ? "Ruangan '{$validated['ruangan']}' sudah digunakan untuk ujian lain pada jam tersebut."
                : "Kelas ini sudah memiliki agenda ujian lain pada jam tersebut.";
            return back()->withErrors(['tanggal_ujian' => $message])->withInput();
        }

        $data = $request->only([
            'mata_kuliah_id', 'dosen_pengampu_id', 'kelas_id', 'prodi_id', 'jurusan_id',
            'tanggal_ujian', 'jam_mulai', 'jam_selesai', 'ruangan', 'jenis_ujian'
        ]);

        $jadwal->update($data);

        // Re-sync Dosen Pengawas
        $jadwal->pengawas()->sync($validated['pengawas_ids']);

        // Re-sync Mahasiswa participants
        $mahasiswaIds = Mahasiswa::where('kelas_id', $validated['kelas_id'])->pluck('id');
        $jadwal->peserta()->sync($mahasiswaIds);

        return redirect()->route('jadwal-ujian.index')->with('success', 'Jadwal ujian berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $jadwal = JadwalUjian::findOrFail($id);

        // Manually delete/detach relations for absolute completeness
        $jadwal->peserta()->detach();
        $jadwal->pengawas()->detach();
        $jadwal->notifikasi()->delete();
        $jadwal->reminderLog()->delete();
        
        $jadwal->delete();

        return redirect()->route('jadwal-ujian.index')->with('success', 'Jadwal ujian beserta relasi terkait berhasil dihapus.');
    }

    /**
     * Show the participant list of a specific exam.
     */
    public function peserta($id)
    {
        $jadwal = JadwalUjian::with(['kelas', 'mataKuliah', 'dosenPengampu'])->findOrFail($id);
        
        // Eager load notifications filtered by this exam schedule
        $pesertas = $jadwal->peserta()
            ->with(['notifikasi' => function ($query) use ($jadwal) {
                $query->where('jadwal_ujian_id', $jadwal->id);
            }])
            ->get();

        return view('admin.jadwal-ujian.peserta', compact('jadwal', 'pesertas'));
    }
}
