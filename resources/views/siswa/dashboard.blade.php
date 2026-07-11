@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">Halo, {{ $calonSiswa->nama_lengkap ?? auth()->user()->name }} 👋</h1>
    <a href="{{ route('siswa.pendaftaran.create') }}"
       class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
        + Formulir Pendaftaran Baru
    </a>
</div>

@if ($pendaftarans->isEmpty())
    <div class="bg-white border border-dashed border-slate-300 rounded-xl p-10 text-center text-slate-500">
        Kamu belum membuat pendaftaran. Klik tombol di atas untuk mulai mendaftar.
    </div>
@else
    <div class="grid gap-4">
        @foreach ($pendaftarans as $p)
            @php
                $statusColor = match($p->status) {
                    'diterima' => 'bg-emerald-100 text-emerald-700',
                    'ditolak' => 'bg-red-100 text-red-700',
                    'cadangan' => 'bg-amber-100 text-amber-700',
                    'draft' => 'bg-slate-100 text-slate-600',
                    default => 'bg-brand-100 text-brand-700',
                };
            @endphp
            <a href="{{ route('siswa.pendaftaran.status', $p) }}"
               class="block bg-white border border-slate-200 rounded-xl p-5 shadow-sm hover:shadow-md transition">
                <div class="flex items-center justify-between">
                    <div>
                        <div class="font-medium">{{ $p->no_pendaftaran }}</div>
                        <div class="text-sm text-slate-500">
                            Pilihan 1: {{ $p->jurusanPilihan1->nama_jurusan ?? '-' }} &middot; Gelombang {{ $p->gelombang }}
                        </div>
                    </div>
                    <span class="text-xs font-medium px-3 py-1 rounded-full {{ $statusColor }}">
                        {{ str($p->status)->headline() }}
                    </span>
                </div>
            </a>
        @endforeach
    </div>
@endif
@endsection
