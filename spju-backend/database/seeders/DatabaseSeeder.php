<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Truncate tables before seeding to make it idempotent
        \Illuminate\Support\Facades\Schema::disableForeignKeyConstraints();
        User::truncate();
        \App\Models\Jurusan::truncate();
        \App\Models\ProgramStudi::truncate();
        \App\Models\Kelas::truncate();
        \App\Models\MataKuliah::truncate();
        \App\Models\Dosen::truncate();
        \App\Models\Mahasiswa::truncate();
        \App\Models\JadwalUjian::truncate();
        \Illuminate\Support\Facades\DB::table('jadwal_ujian_pengawas')->truncate();
        \Illuminate\Support\Facades\DB::table('jadwal_ujian_peserta')->truncate();
        \Illuminate\Support\Facades\DB::table('notifikasi')->truncate();
        \Illuminate\Support\Facades\DB::table('reminder_log')->truncate();
        \Illuminate\Support\Facades\Schema::enableForeignKeyConstraints();

        // 1. Create Admin
        $admin = User::create([
            'name' => 'Administrator SPJU',
            'email' => 'admin@spju.ac.id',
            'password' => \Illuminate\Support\Facades\Hash::make('admin123'),
            'role' => 'admin',
        ]);

        // 2. Create 5 Jurusan
        $jurElektro = \App\Models\Jurusan::create(['nama_jurusan' => 'Elektro', 'kode_jurusan' => 'EL']);
        $jurBisnis = \App\Models\Jurusan::create(['nama_jurusan' => 'Bisnis Digital', 'kode_jurusan' => 'BD']);
        $jurTambang = \App\Models\Jurusan::create(['nama_jurusan' => 'Tambang', 'kode_jurusan' => 'TB']);
        $jurMesin = \App\Models\Jurusan::create(['nama_jurusan' => 'Mesin', 'kode_jurusan' => 'MS']);
        $jurAlatBerat = \App\Models\Jurusan::create(['nama_jurusan' => 'Alat Berat', 'kode_jurusan' => 'AB']);

        // 3. Create 3 Program Studi (distributed)
        $prodiElektro = \App\Models\ProgramStudi::create([
            'jurusan_id' => $jurElektro->id,
            'nama_prodi' => 'D4 Teknik Elektronika',
            'kode_prodi' => 'D4-EL',
        ]);

        $prodiBisnis = \App\Models\ProgramStudi::create([
            'jurusan_id' => $jurBisnis->id,
            'nama_prodi' => 'S1 Bisnis Digital',
            'kode_prodi' => 'S1-BD',
        ]);

        $prodiTambang = \App\Models\ProgramStudi::create([
            'jurusan_id' => $jurTambang->id,
            'nama_prodi' => 'D3 Teknik Pertambangan',
            'kode_prodi' => 'D3-TB',
        ]);

        // 4. Create 3 Kelas (1 for each Prodi)
        $kelasElektro = \App\Models\Kelas::create([
            'prodi_id' => $prodiElektro->id,
            'nama_kelas' => 'EL-4A',
            'angkatan' => 2023,
        ]);

        $kelasBisnis = \App\Models\Kelas::create([
            'prodi_id' => $prodiBisnis->id,
            'nama_kelas' => 'BD-2B',
            'angkatan' => 2024,
        ]);

        $kelasTambang = \App\Models\Kelas::create([
            'prodi_id' => $prodiTambang->id,
            'nama_kelas' => 'TB-3A',
            'angkatan' => 2023,
        ]);

        // 5. Create 3 Mata Kuliah (1 for each Prodi)
        $mkElektro = \App\Models\MataKuliah::create([
            'prodi_id' => $prodiElektro->id,
            'kode_mk' => 'EL-101',
            'nama_mk' => 'Instalasi Listrik Industri',
            'sks' => 3,
        ]);

        $mkBisnis = \App\Models\MataKuliah::create([
            'prodi_id' => $prodiBisnis->id,
            'kode_mk' => 'BD-102',
            'nama_mk' => 'E-Commerce Marketing',
            'sks' => 3,
        ]);

        $mkTambang = \App\Models\MataKuliah::create([
            'prodi_id' => $prodiTambang->id,
            'kode_mk' => 'TB-103',
            'nama_mk' => 'Geologi Fisik',
            'sks' => 2,
        ]);

        // 6. Create 7 Dosen
        $dosens = [];
        $dosenNames = [
            'Budi Santoso', 'Siti Rahma', 'Ahmad Hidayat', 
            'Dewi Lestari', 'Eko Prasetyo', 'Rina Wijaya', 'Heri Susanto'
        ];

        foreach ($dosenNames as $index => $name) {
            $num = $index + 1;
            $dosens[] = \App\Models\Dosen::create([
                'nidn' => "1000000{$num}",
                'nama' => $name,
                'email' => "dosen{$num}@spju.ac.id",
                'password' => 'password123', // auto-hashed by model cast
                'no_hp' => "08123456780{$num}",
            ]);
        }

        // 7. Create 12 Mahasiswa (distributed across 3 classes, 4 students each)
        $mhsNames = [
            'Adit Pratama', 'Bella Citra', 'Candra Wijaya', 'Dina Amelia',
            'Elvan Putra', 'Fani Rahayu', 'Gilang Ramadhan', 'Hana Pertiwi',
            'Indra Lesmana', 'Jihan Alifah', 'Kiki Saputra', 'Lia Rahmawati'
        ];

        $kelasArray = [$kelasElektro, $kelasBisnis, $kelasTambang];
        $prodiArray = [$prodiElektro, $prodiBisnis, $prodiTambang];

        foreach ($mhsNames as $index => $name) {
            $num = $index + 1;
            $classIdx = $index % 3;
            $kelasObj = $kelasArray[$classIdx];
            $prodiObj = $prodiArray[$classIdx];

            \App\Models\Mahasiswa::create([
                'prodi_id' => $prodiObj->id,
                'kelas_id' => $kelasObj->id,
                'nim' => sprintf('23151010%02d', $num),
                'nama' => $name,
                'email' => "mahasiswa{$num}@spju.ac.id",
                'password' => 'password123', // auto-hashed by model cast
                'no_hp' => sprintf('0823456789%02d', $num),
            ]);
        }

        // 8. Create some JadwalUjian for testing
        // Jadwal 1: Elektro, Pengampu = Dosen 1, Pengawas = Dosen 2 & 3
        $jadwal1 = \App\Models\JadwalUjian::create([
            'mata_kuliah_id' => $mkElektro->id,
            'dosen_pengampu_id' => $dosens[0]->id,
            'kelas_id' => $kelasElektro->id,
            'prodi_id' => $prodiElektro->id,
            'jurusan_id' => $jurElektro->id,
            'tanggal_ujian' => now()->addDays(2)->format('Y-m-d'),
            'jam_mulai' => '08:00:00',
            'jam_selesai' => '10:00:00',
            'ruangan' => 'R-201',
            'jenis_ujian' => 'UTS',
            'created_by' => $admin->id,
        ]);
        $jadwal1->pengawas()->attach([$dosens[1]->id, $dosens[2]->id]);
        $jadwal1->peserta()->attach(
            \App\Models\Mahasiswa::where('kelas_id', $kelasElektro->id)->pluck('id')->toArray()
        );

        // Jadwal 2: Bisnis Digital, Pengampu = Dosen 4, Pengawas = Dosen 5
        $jadwal2 = \App\Models\JadwalUjian::create([
            'mata_kuliah_id' => $mkBisnis->id,
            'dosen_pengampu_id' => $dosens[3]->id,
            'kelas_id' => $kelasBisnis->id,
            'prodi_id' => $prodiBisnis->id,
            'jurusan_id' => $jurBisnis->id,
            'tanggal_ujian' => now()->addDays(4)->format('Y-m-d'),
            'jam_mulai' => '10:30:00',
            'jam_selesai' => '12:30:00',
            'ruangan' => 'R-305',
            'jenis_ujian' => 'UAS',
            'created_by' => $admin->id,
        ]);
        $jadwal2->pengawas()->attach([$dosens[4]->id]);
        $jadwal2->peserta()->attach(
            \App\Models\Mahasiswa::where('kelas_id', $kelasBisnis->id)->pluck('id')->toArray()
        );

        // Jadwal 3: Tambang, Pengampu = Dosen 6, Pengawas = Dosen 7
        $jadwal3 = \App\Models\JadwalUjian::create([
            'mata_kuliah_id' => $mkTambang->id,
            'dosen_pengampu_id' => $dosens[5]->id,
            'kelas_id' => $kelasTambang->id,
            'prodi_id' => $prodiTambang->id,
            'jurusan_id' => $jurTambang->id,
            'tanggal_ujian' => now()->addDays(6)->format('Y-m-d'),
            'jam_mulai' => '13:00:00',
            'jam_selesai' => '15:00:00',
            'ruangan' => 'R-401',
            'jenis_ujian' => 'UTS',
            'created_by' => $admin->id,
        ]);
        $jadwal3->pengawas()->attach([$dosens[6]->id]);
        $jadwal3->peserta()->attach(
            \App\Models\Mahasiswa::where('kelas_id', $kelasTambang->id)->pluck('id')->toArray()
        );
    }
}
