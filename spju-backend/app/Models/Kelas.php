<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kelas extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'kelas';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'prodi_id',
        'nama_kelas',
        'angkatan',
    ];

    /**
     * Get the program studi that owns the kelas.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'prodi_id');
    }

    /**
     * Get the mahasiswa for the kelas.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function mahasiswa()
    {
        return $this->hasMany(Mahasiswa::class, 'kelas_id');
    }

    /**
     * Get the jadwal ujian via the jadwal_ujian_peserta pivot table (relating students to exams).
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function jadwalUjian()
    {
        // Note: The database table 'jadwal_ujian_peserta' relates 'mahasiswa' and 'jadwal_ujian'.
        // Since 'Kelas' does not have a direct foreign key on 'jadwal_ujian_peserta', we define the relation using 'mahasiswa_id'.
        return $this->belongsToMany(JadwalUjian::class, 'jadwal_ujian_peserta', 'mahasiswa_id', 'jadwal_ujian_id');
    }

    /**
     * Get the direct jadwal ujian for the kelas (using the foreign key 'kelas_id' in 'jadwal_ujian').
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jadwalUjianDirect()
    {
        return $this->hasMany(JadwalUjian::class, 'kelas_id');
    }
}
