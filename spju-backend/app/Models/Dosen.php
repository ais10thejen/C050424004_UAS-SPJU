<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class Dosen extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'dosen';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nidn',
        'nama',
        'email',
        'password',
        'no_hp',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    /**
     * Get the jadwal ujian where this dosen is the pengampu.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function jadwalUjian()
    {
        return $this->hasMany(JadwalUjian::class, 'dosen_pengampu_id');
    }

    /**
     * Get the jadwal ujian where this dosen is the pengawas.
     *
     * @return \Illuminate\Database\Eloquent\Relations\BelongsToMany
     */
    public function jadwalUjianPengawas()
    {
        return $this->belongsToMany(JadwalUjian::class, 'jadwal_ujian_pengawas', 'dosen_id', 'jadwal_ujian_id');
    }

    /**
     * Get all of the dosen's notifications.
     *
     * @return \Illuminate\Database\Eloquent\Relations\MorphMany
     */
    public function notifikasi()
    {
        return $this->morphMany(Notifikasi::class, 'notifiable');
    }
}
