<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\BerkasPendaftaran;
use App\Models\Jurusan;
use App\Models\Pendaftaran;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;

class PendaftaranController extends Controller
{
    public function dashboard()
    {
        $calonSiswa = Auth::user()->calonSiswa;
        $pendaftarans = $calonSiswa
            ? Pendaftaran::with(['jurusanPilihan1', 'pengumuman'])
                ->where('calon_siswa_id', $calonSiswa->id)
                ->latest()
                ->get()
            : collect();

        return view('siswa.dashboard', compact('calonSiswa', 'pendaftarans'));
    }

    public function createBiodataDanForm()
    {
        $calonSiswa = Auth::user()->calonSiswa;
        $jurusans = Jurusan::where('is_aktif', true)->get();

        return view('siswa.form', compact('calonSiswa', 'jurusans'));
    }

    public function store(Request $request)
    {
        $calonSiswa = Auth::user()->calonSiswa;

        $data = $request->validate([
            'jenis_kelamin' => ['required', 'in:L,P'],
            'tempat_lahir' => ['nullable', 'string', 'max:100'],
            'tanggal_lahir' => ['nullable', 'date'],
            'alamat' => ['nullable', 'string'],
            'no_hp' => ['nullable', 'string', 'max:20'],
            'asal_sekolah' => ['nullable', 'string', 'max:150'],
            'nama_ayah' => ['nullable', 'string', 'max:100'],
            'nama_ibu' => ['nullable', 'string', 'max:100'],
            'jurusan_pilihan_1_id' => ['required', 'exists:jurusans,id'],
            'jurusan_pilihan_2_id' => ['nullable', 'exists:jurusans,id', 'different:jurusan_pilihan_1_id'],
            'gelombang' => ['required', 'string', 'max:20'],
        ]);

        // Lengkapi biodata calon siswa
        $calonSiswa->update($request->only([
            'jenis_kelamin', 'tempat_lahir', 'tanggal_lahir', 'alamat',
            'no_hp', 'asal_sekolah', 'nama_ayah', 'nama_ibu',
        ]));

        $pendaftaran = Pendaftaran::create([
            'calon_siswa_id' => $calonSiswa->id,
            'jurusan_pilihan_1_id' => $data['jurusan_pilihan_1_id'],
            'jurusan_pilihan_2_id' => $data['jurusan_pilihan_2_id'] ?? null,
            'no_pendaftaran' => 'PSB-'.now()->format('Y').'-'.strtoupper(Str::random(6)),
            'gelombang' => $data['gelombang'],
            'status' => 'diajukan',
            'tanggal_daftar' => now(),
        ]);

        return redirect()->route('siswa.pendaftaran.upload', $pendaftaran)
            ->with('status', 'Formulir pendaftaran tersimpan. Silakan lanjut upload berkas.');
    }

    public function uploadForm(Pendaftaran $pendaftaran)
    {
        $this->authorizeOwner($pendaftaran);
        $pendaftaran->load('berkas');

        $jenisBerkas = [
            'pas_foto' => 'Pas Foto',
            'skl' => 'SKL (Surat Keterangan Lulus)',
            'ijazah_smp' => 'Ijazah SMP',
            'kartu_keluarga' => 'Kartu Keluarga',
        ];

        return view('siswa.upload', compact('pendaftaran', 'jenisBerkas'));
    }

    public function storeBerkas(Request $request, Pendaftaran $pendaftaran)
    {
        $this->authorizeOwner($pendaftaran);

        $data = $request->validate([
            'jenis_berkas' => ['required', 'in:pas_foto,skl,ijazah_smp,kartu_keluarga'],
            'file' => ['required', 'file', 'mimes:pdf,jpg,jpeg,png', 'max:2048'],
        ]);

        $path = $request->file('file')->store('berkas-pendaftaran', 'public');

        BerkasPendaftaran::updateOrCreate(
            ['pendaftaran_id' => $pendaftaran->id, 'jenis_berkas' => $data['jenis_berkas']],
            ['file_path' => $path, 'status_verifikasi' => 'pending', 'catatan_verifikasi' => null]
        );

        return back()->with('status', 'Berkas berhasil diunggah, menunggu verifikasi.');
    }

    public function status(Pendaftaran $pendaftaran)
    {
        $this->authorizeOwner($pendaftaran);
        $pendaftaran->load(['berkas', 'nilaiSeleksis', 'pengumuman', 'jurusanPilihan1', 'jurusanPilihan2']);

        return view('siswa.status', compact('pendaftaran'));
    }

    private function authorizeOwner(Pendaftaran $pendaftaran): void
    {
        abort_unless(
            $pendaftaran->calon_siswa_id === Auth::user()->calonSiswa?->id,
            403
        );
    }
}
