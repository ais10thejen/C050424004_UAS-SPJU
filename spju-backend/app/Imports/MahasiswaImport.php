<?php

namespace App\Imports;

use App\Models\Mahasiswa;
use App\Models\ProgramStudi;
use App\Models\Kelas;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class MahasiswaImport implements ToCollection, WithHeadingRow
{
    /**
     * Import a collection of rows from Excel.
     *
     * @param Collection $rows
     */
    public function collection(Collection $rows)
    {
        foreach ($rows as $row) {
            // Check for required fields (convert keys to slugs as per WithHeadingRow behavior)
            if (empty($row['nim']) || empty($row['nama']) || empty($row['email']) || empty($row['kode_prodi']) || empty($row['nama_kelas']) || empty($row['angkatan'])) {
                continue;
            }

            // Find matching Program Studi
            $prodi = ProgramStudi::where('kode_prodi', trim($row['kode_prodi']))->first();
            if (!$prodi) {
                // If Program Studi code does not match database, skip this row
                continue;
            }

            // Find or create the class (Kelas) matching prodi, class name, and year
            $kelas = Kelas::firstOrCreate([
                'prodi_id' => $prodi->id,
                'nama_kelas' => trim($row['nama_kelas']),
                'angkatan' => trim($row['angkatan']),
            ]);

            // Create new Mahasiswa or update details of existing one (without resetting password)
            $mahasiswa = Mahasiswa::where('nim', trim($row['nim']))->first();
            
            if ($mahasiswa) {
                $mahasiswa->update([
                    'nama' => trim($row['nama']),
                    'email' => trim($row['email']),
                    'no_hp' => isset($row['no_hp']) ? trim($row['no_hp']) : null,
                    'prodi_id' => $prodi->id,
                    'kelas_id' => $kelas->id,
                ]);
            } else {
                Mahasiswa::create([
                    'nim' => trim($row['nim']),
                    'nama' => trim($row['nama']),
                    'email' => trim($row['email']),
                    'no_hp' => isset($row['no_hp']) ? trim($row['no_hp']) : null,
                    'password' => Hash::make(trim($row['nim'])), // Default password is NIM
                    'prodi_id' => $prodi->id,
                    'kelas_id' => $kelas->id,
                ]);
            }
        }
    }
}
