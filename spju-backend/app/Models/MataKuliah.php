<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MataKuliah extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'mata_kuliah';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'prodi_id',
        'kode_mk',
        'nama_mk',
        'sks',
    ];

    /**
     * Get the program studi that owns the mata kuliah.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsTo
     */
    public function programStudi()
    {
        return $this->belongsTo(ProgramStudi::class, 'prodi_id');
    }

    /**
     * Get the jadwal ujian for the mata kuliah.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jadwalUjian()
    {
        return $this->hasMany(JadwalUjian::class, 'mata_kuliah_id');
    }
}
