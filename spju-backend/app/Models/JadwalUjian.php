<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JadwalUjian extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'jadwal_ujian';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'mata_kuliah_id',
        'dosen_pengampu_id',
        'kelas_id',
        'prodi_id',
        'jurusan_id',
        'tanggal_ujian',
        'jam_mulai',
        'jam_selesai',
        'ruangan',
        'jenis_ujian',
        'created_by',
    ];

    /**
     * Get the mata kuliah for this jadwal ujian.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function mataKuliah()
    {
        return $this->belongsTo(MataKuliah::class, 'mata_kuliah_id');
    }

    /**
     * Get the dosen pengampu for this jadwal ujian.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function dosenPengampu()
    {
        return $this->belongsTo(Dosen::class, 'dosen_pengampu_id');
    }

    /**
     * Get the kelas for this jadwal ujian.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function kelas()
    {
        return $this->belongsTo(Kelas::class, 'kelas_id');
    }

    /**
     * Get the program studi for this jadwal ujian.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'prodi_id');
    }

    /**
     * Get the jurusan for this jadwal ujian.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function jurusan()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_id');
    }

    /**
     * Get the user who created this jadwal ujian.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function creator()
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the dosen pengawas for this jadwal ujian.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function pengawas()
    {
        return $this->belongsToMany(Dosen::class, 'jadwal_ujian_pengawas', 'jadwal_ujian_id', 'dosen_id');
    }

    /**
     * Get the mahasiswa peserta for this jadwal ujian.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function peserta()
    {
        return $this->belongsToMany(Mahasiswa::class, 'jadwal_ujian_peserta', 'jadwal_ujian_id', 'mahasiswa_id');
    }

    /**
     * Get the reminder log associated with this jadwal ujian.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasOne
     */
    public function reminderLog()
    {
        return $this->hasOne(ReminderLog::class, 'jadwal_ujian_id');
    }

    /**
     * Get the notifikasi for this jadwal ujian.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function notifikasi()
    {
        return $this->hasMany(Notifikasi::class, 'jadwal_ujian_id');
    }
}
