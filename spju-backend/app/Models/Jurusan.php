<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'jurusan';

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'nama_jurusan',
        'kode_jurusan',
    ];

    /**
     * Get the program studi for the jurusan.
     *
     * @return \Illuminate\Database\Eloquent\Relations\HasMany
     */
    public function programStudi()
    {
        return $this->hasMany(ProgramStudi::class, 'jurusan_id');
    }
}
