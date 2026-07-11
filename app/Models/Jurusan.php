<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Jurusan extends Model
{
    protected $fillable = [
        'kode_jurusan', 'nama_jurusan', 'kuota', 'deskripsi', 'is_aktif',
    ];

    protected $casts = [
        'is_aktif' => 'boolean',
    ];

    public function pendaftaranPilihan1()
    {
        return $this->hasMany(Pendaftaran::class, 'jurusan_pilihan_1_id');
    }

    public function pendaftaranPilihan2()
    {
        return $this->hasMany(Pendaftaran::class, 'jurusan_pilihan_2_id');
    }
}
