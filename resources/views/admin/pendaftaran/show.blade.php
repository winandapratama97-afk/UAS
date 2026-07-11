@extends('layouts.app')

@section('title', 'Detail Pendaftar')

@section('content')
@php
    $statusColor = match($pendaftaran->status) {
        'diterima' => 'bg-emerald-100 text-emerald-700',
        'ditolak' => 'bg-red-100 text-red-700',
        'cadangan' => 'bg-amber-100 text-amber-700',
        'draft' => 'bg-slate-100 text-slate-600',
        default => 'bg-brand-100 text-brand-700',
    };
    $jenisBerkasLabel = [
        'pas_foto' => 'Pas Foto', 'skl' => 'SKL (Surat Keterangan Lulus)',
        'ijazah_smp' => 'Ijazah SMP', 'kartu_keluarga' => 'Kartu Keluarga',
    ];
@endphp

<a href="{{ route('admin.pendaftaran.index') }}" class="text-sm text-brand-600 hover:underline">&larr; Kembali</a>

<div class="flex items-center justify-between mt-4 mb-6">
    <h1 class="text-2xl font-semibold">{{ $pendaftaran->no_pendaftaran }}</h1>
    <span class="text-xs font-medium px-3 py-1 rounded-full {{ $statusColor }}">{{ str($pendaftaran->status)->headline() }}</span>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
            <h2 class="font-semibold mb-3">Biodata</h2>
            <dl class="text-sm space-y-1.5">
                <div class="flex justify-between"><dt class="text-slate-500">Nama</dt><dd>{{ $pendaftaran->calonSiswa->nama_lengkap }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">NISN</dt><dd>{{ $pendaftaran->calonSiswa->nisn }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Asal Sekolah</dt><dd>{{ $pendaftaran->calonSiswa->asal_sekolah ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">No. HP</dt><dd>{{ $pendaftaran->calonSiswa->no_hp ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Pilihan 1</dt><dd>{{ $pendaftaran->jurusanPilihan1->nama_jurusan ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-slate-500">Pilihan 2</dt><dd>{{ $pendaftaran->jurusanPilihan2->nama_jurusan ?? '-' }}</dd></div>
            </dl>
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
            <h2 class="font-semibold mb-3">Pengumuman</h2>
            <form method="POST" action="{{ route('admin.pendaftaran.pengumuman', $pendaftaran) }}" class="space-y-3">
                @csrf
                <select name="status_akhir" required class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                    <option value="">Pilih hasil akhir</option>
                    <option value="lulus" @selected(optional($pendaftaran->pengumuman)->status_akhir === 'lulus')>Lulus</option>
                    <option value="tidak_lulus" @selected(optional($pendaftaran->pengumuman)->status_akhir === 'tidak_lulus')>Tidak Lulus</option>
                    <option value="cadangan" @selected(optional($pendaftaran->pengumuman)->status_akhir === 'cadangan')>Cadangan</option>
                </select>
                <input type="date" name="tanggal_pengumuman" required
                       value="{{ optional($pendaftaran->pengumuman)->tanggal_pengumuman ?? now()->toDateString() }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">
                <textarea name="keterangan" rows="2" placeholder="Keterangan (opsional)"
                          class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm">{{ optional($pendaftaran->pengumuman)->keterangan }}</textarea>
                <button class="w-full bg-brand-600 hover:bg-brand-700 text-white py-2 rounded-lg text-sm font-medium">
                    Simpan Pengumuman
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
            <h2 class="font-semibold mb-4">Verifikasi Berkas</h2>
            @forelse ($pendaftaran->berkas as $b)
                <div class="border border-slate-100 rounded-lg p-4 mb-3 last:mb-0">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-medium text-sm">{{ $jenisBerkasLabel[$b->jenis_berkas] ?? $b->jenis_berkas }}</span>
                        <a href="{{ asset('storage/'.$b->file_path) }}" target="_blank" class="text-xs text-brand-600 hover:underline">Lihat File</a>
                    </div>
                    <form method="POST" action="{{ route('admin.berkas.verifikasi', $b) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        <select name="status_verifikasi" class="rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                            <option value="diterima" @selected($b->status_verifikasi === 'diterima')>Diterima</option>
                            <option value="ditolak" @selected($b->status_verifikasi === 'ditolak')>Ditolak</option>
                        </select>
                        <input type="text" name="catatan_verifikasi" placeholder="Catatan (opsional)" value="{{ $b->catatan_verifikasi }}"
                               class="flex-1 min-w-[10rem] rounded-lg border border-slate-300 px-2 py-1.5 text-xs">
                        <button class="bg-slate-800 hover:bg-slate-900 text-white px-3 py-1.5 rounded-lg text-xs font-medium">
                            Update
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-sm text-slate-400">Belum ada berkas diunggah.</p>
            @endforelse
        </div>

        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
            <h2 class="font-semibold mb-4">Nilai Seleksi</h2>

            @if ($pendaftaran->nilaiSeleksis->isNotEmpty())
                <table class="w-full text-sm mb-4">
                    <thead>
                        <tr class="text-left text-slate-500 border-b border-slate-200">
                            <th class="py-1.5">Jenis</th><th>Komponen</th><th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendaftaran->nilaiSeleksis as $n)
                            <tr class="border-b border-slate-100 last:border-0">
                                <td class="py-1.5">{{ str($n->jenis_nilai)->headline() }}</td>
                                <td>{{ $n->nama_komponen }}</td>
                                <td class="font-medium">{{ $n->nilai }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <form method="POST" action="{{ route('admin.pendaftaran.nilai', $pendaftaran) }}" class="flex flex-wrap gap-2 items-end">
                @csrf
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Jenis</label>
                    <select name="jenis_nilai" required class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                        <option value="rapor">Rapor</option>
                        <option value="tes_tulis">Tes Tulis</option>
                        <option value="wawancara">Wawancara</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Komponen</label>
                    <input type="text" name="nama_komponen" required placeholder="cth: Matematika"
                           class="rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                </div>
                <div>
                    <label class="block text-xs text-slate-500 mb-1">Nilai</label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai" required
                           class="w-24 rounded-lg border border-slate-300 px-2 py-1.5 text-sm">
                </div>
                <button class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-1.5 rounded-lg text-sm font-medium">
                    Tambah Nilai
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
