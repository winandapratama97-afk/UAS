<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\BerkasPendaftaran;
use App\Models\Pendaftaran;
use App\Models\Pengumuman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PendaftaranController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total' => Pendaftaran::count(),
            'diajukan' => Pendaftaran::where('status', 'diajukan')->count(),
            'verifikasi_berkas' => Pendaftaran::where('status', 'verifikasi_berkas')->count(),
            'diterima' => Pendaftaran::where('status', 'diterima')->count(),
            'ditolak' => Pendaftaran::where('status', 'ditolak')->count(),
            'cadangan' => Pendaftaran::where('status', 'cadangan')->count(),
        ];

        $terbaru = Pendaftaran::with('calonSiswa', 'jurusanPilihan1')->latest()->take(8)->get();

        return view('admin.dashboard', compact('stats', 'terbaru'));
    }

    public function index(Request $request)
    {
        $query = Pendaftaran::with(['calonSiswa', 'jurusanPilihan1']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('jurusan_id')) {
            $query->where('jurusan_pilihan_1_id', $request->jurusan_id);
        }

        $pendaftarans = $query->latest()->paginate(15)->withQueryString();
        $jurusans = \App\Models\Jurusan::orderBy('nama_jurusan')->get();

        return view('admin.pendaftaran.index', compact('pendaftarans', 'jurusans'));
    }

    public function show(Pendaftaran $pendaftaran)
    {
        $pendaftaran->load(['calonSiswa', 'jurusanPilihan1', 'jurusanPilihan2', 'berkas', 'nilaiSeleksis', 'pengumuman']);

        return view('admin.pendaftaran.show', compact('pendaftaran'));
    }

    public function verifikasiBerkas(Request $request, BerkasPendaftaran $berkas)
    {
        $data = $request->validate([
            'status_verifikasi' => ['required', 'in:diterima,ditolak'],
            'catatan_verifikasi' => ['nullable', 'string'],
        ]);

        $berkas->update([
            'status_verifikasi' => $data['status_verifikasi'],
            'catatan_verifikasi' => $data['catatan_verifikasi'] ?? null,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        $pendaftaran = $berkas->pendaftaran;
        if ($pendaftaran->status === 'diajukan') {
            $pendaftaran->update(['status' => 'verifikasi_berkas']);
        }

        return back()->with('status', 'Status berkas berhasil diperbarui.');
    }

    public function simpanNilai(Request $request, Pendaftaran $pendaftaran)
    {
        $data = $request->validate([
            'jenis_nilai' => ['required', 'in:rapor,tes_tulis,wawancara'],
            'nama_komponen' => ['required', 'string', 'max:100'],
            'nilai' => ['required', 'numeric', 'min:0', 'max:100'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $pendaftaran->nilaiSeleksis()->create($data + ['input_by' => Auth::id()]);

        if ($pendaftaran->status === 'verifikasi_berkas') {
            $pendaftaran->update(['status' => 'seleksi']);
        }

        return back()->with('status', 'Nilai berhasil disimpan.');
    }

    public function simpanPengumuman(Request $request, Pendaftaran $pendaftaran)
    {
        $data = $request->validate([
            'status_akhir' => ['required', 'in:lulus,tidak_lulus,cadangan'],
            'tanggal_pengumuman' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
        ]);

        Pengumuman::updateOrCreate(['pendaftaran_id' => $pendaftaran->id], $data);

        $pendaftaran->update([
            'status' => match ($data['status_akhir']) {
                'lulus' => 'diterima',
                'tidak_lulus' => 'ditolak',
                'cadangan' => 'cadangan',
            },
        ]);

        return back()->with('status', 'Hasil pengumuman berhasil disimpan.');
    }
}
