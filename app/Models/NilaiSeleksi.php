<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class NilaiSeleksi extends Model
{
    protected $table = 'nilai_seleksis';

    protected $fillable = [
        'pendaftaran_id', 'jenis_nilai', 'nama_komponen', 'nilai', 'keterangan', 'input_by',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }

    public function penginput()
    {
        return $this->belongsTo(User::class, 'input_by');
    }
}
