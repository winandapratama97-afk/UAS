@extends('layouts.app')

@section('title', 'Status Pendaftaran')

@section('content')
@php
    $statusColor = match($pendaftaran->status) {
        'diterima' => 'bg-emerald-100 text-emerald-700',
        'ditolak' => 'bg-red-100 text-red-700',
        'cadangan' => 'bg-amber-100 text-amber-700',
        'draft' => 'bg-slate-100 text-slate-600',
        default => 'bg-brand-100 text-brand-700',
    };
@endphp

<div class="max-w-2xl mx-auto space-y-6">
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-8">
        <div class="flex items-center justify-between mb-4">
            <h1 class="text-xl font-semibold">{{ $pendaftaran->no_pendaftaran }}</h1>
            <span class="text-xs font-medium px-3 py-1 rounded-full {{ $statusColor }}">
                {{ str($pendaftaran->status)->headline() }}
            </span>
        </div>
        <dl class="grid grid-cols-2 gap-y-2 text-sm">
            <dt class="text-slate-500">Pilihan Jurusan 1</dt>
            <dd>{{ $pendaftaran->jurusanPilihan1->nama_jurusan ?? '-' }}</dd>
            <dt class="text-slate-500">Pilihan Jurusan 2</dt>
            <dd>{{ $pendaftaran->jurusanPilihan2->nama_jurusan ?? '-' }}</dd>
            <dt class="text-slate-500">Gelombang</dt>
            <dd>{{ $pendaftaran->gelombang }}</dd>
            <dt class="text-slate-500">Tanggal Daftar</dt>
            <dd>{{ \Illuminate\Support\Carbon::parse($pendaftaran->tanggal_daftar)->translatedFormat('d F Y') }}</dd>
        </dl>
        @if ($pendaftaran->catatan_admin)
            <div class="mt-4 text-sm bg-slate-50 border border-slate-200 rounded-lg p-3">
                <span class="font-medium">Catatan Admin:</span> {{ $pendaftaran->catatan_admin }}
            </div>
        @endif
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-8">
        <h2 class="font-semibold mb-4">Status Berkas</h2>
        @php
            $jenisBerkasLabel = [
                'pas_foto' => 'Pas Foto', 'skl' => 'SKL (Surat Keterangan Lulus)',
                'ijazah_smp' => 'Ijazah SMP', 'kartu_keluarga' => 'Kartu Keluarga',
            ];
        @endphp
        @forelse ($pendaftaran->berkas as $b)
            <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0 text-sm">
                <span>{{ $jenisBerkasLabel[$b->jenis_berkas] ?? $b->jenis_berkas }}</span>
                <span class="text-xs font-medium">{{ ucfirst($b->status_verifikasi) }}</span>
            </div>
        @empty
            <p class="text-sm text-slate-400">Belum ada berkas.</p>
        @endforelse
        <a href="{{ route('siswa.pendaftaran.upload', $pendaftaran) }}" class="inline-block mt-4 text-sm text-brand-600 font-medium hover:underline">
            Kelola berkas &rarr;
        </a>
    </div>

    @if ($pendaftaran->nilaiSeleksis->isNotEmpty())
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-8">
            <h2 class="font-semibold mb-4">Nilai Seleksi</h2>
            @foreach ($pendaftaran->nilaiSeleksis as $n)
                <div class="flex items-center justify-between py-2 border-b border-slate-100 last:border-0 text-sm">
                    <span>{{ $n->nama_komponen }} ({{ str($n->jenis_nilai)->headline() }})</span>
                    <span class="font-medium">{{ $n->nilai }}</span>
                </div>
            @endforeach
        </div>
    @endif

    @if ($pendaftaran->pengumuman)
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-8">
            <h2 class="font-semibold mb-2">Pengumuman</h2>
            <p class="text-sm">
                Status akhir: <span class="font-semibold">{{ str($pendaftaran->pengumuman->status_akhir)->headline() }}</span>
                &middot; {{ \Illuminate\Support\Carbon::parse($pendaftaran->pengumuman->tanggal_pengumuman)->translatedFormat('d F Y') }}
            </p>
            @if ($pendaftaran->pengumuman->keterangan)
                <p class="text-sm text-slate-500 mt-1">{{ $pendaftaran->pengumuman->keterangan }}</p>
            @endif
        </div>
    @endif
</div>
@endsection
