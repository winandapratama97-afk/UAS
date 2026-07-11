<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Jurusan;
use App\Models\Pendaftaran;
use Illuminate\Support\Facades\DB;

class LaporanController extends Controller
{
    public function index()
    {
        $rekapPerJurusan = Jurusan::withCount([
            'pendaftaranPilihan1 as jumlah_pendaftar',
            'pendaftaranPilihan1 as jumlah_diterima' => fn ($q) => $q->where('status', 'diterima'),
        ])->orderBy('nama_jurusan')->get();

        $rekapStatus = Pendaftaran::select('status', DB::raw('count(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        $rekapGelombang = Pendaftaran::select('gelombang', DB::raw('count(*) as total'))
            ->groupBy('gelombang')
            ->orderBy('gelombang')
            ->pluck('total', 'gelombang');

        return view('admin.laporan.index', compact('rekapPerJurusan', 'rekapStatus', 'rekapGelombang'));
    }
}
