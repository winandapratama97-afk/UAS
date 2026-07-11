<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumumans';

    protected $fillable = [
        'pendaftaran_id', 'status_akhir', 'tanggal_pengumuman', 'keterangan',
    ];

    protected $casts = [
        'tanggal_pengumuman' => 'date',
    ];

    public function pendaftaran()
    {
        return $this->belongsTo(Pendaftaran::class);
    }
}
