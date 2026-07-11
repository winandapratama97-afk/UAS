<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pendaftaran extends Model
{
    protected $fillable = [
        'calon_siswa_id', 'jurusan_pilihan_1_id', 'jurusan_pilihan_2_id',
        'no_pendaftaran', 'gelombang', 'status', 'catatan_admin', 'tanggal_daftar',
    ];

    protected $casts = [
        'tanggal_daftar' => 'date',
    ];

    public function calonSiswa()
    {
        return $this->belongsTo(CalonSiswa::class);
    }

    public function jurusanPilihan1()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_pilihan_1_id');
    }

    public function jurusanPilihan2()
    {
        return $this->belongsTo(Jurusan::class, 'jurusan_pilihan_2_id');
    }

    public function berkas()
    {
        return $this->hasMany(BerkasPendaftaran::class);
    }

    public function nilaiSeleksis()
    {
        return $this->hasMany(NilaiSeleksi::class);
    }

    public function pengumuman()
    {
        return $this->hasOne(Pengumuman::class);
    }
}
