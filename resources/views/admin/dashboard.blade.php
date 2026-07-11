@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Dashboard Admin PSB</h1>

<div class="grid grid-cols-2 md:grid-cols-6 gap-4 mb-8">
    @foreach ([
        ['label' => 'Total', 'value' => $stats['total'], 'color' => 'bg-slate-100 text-slate-700'],
        ['label' => 'Diajukan', 'value' => $stats['diajukan'], 'color' => 'bg-brand-100 text-brand-700'],
        ['label' => 'Verifikasi', 'value' => $stats['verifikasi_berkas'], 'color' => 'bg-amber-100 text-amber-700'],
        ['label' => 'Diterima', 'value' => $stats['diterima'], 'color' => 'bg-emerald-100 text-emerald-700'],
        ['label' => 'Ditolak', 'value' => $stats['ditolak'], 'color' => 'bg-red-100 text-red-700'],
        ['label' => 'Cadangan', 'value' => $stats['cadangan'], 'color' => 'bg-purple-100 text-purple-700'],
    ] as $card)
        <div class="rounded-xl p-4 {{ $card['color'] }}">
            <div class="text-2xl font-bold">{{ $card['value'] }}</div>
            <div class="text-xs font-medium mt-1">{{ $card['label'] }}</div>
        </div>
    @endforeach
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
    <div class="flex items-center justify-between mb-4">
        <h2 class="font-semibold">Pendaftar Terbaru</h2>
        <a href="{{ route('admin.pendaftaran.index') }}" class="text-sm text-brand-600 font-medium hover:underline">Lihat semua &rarr;</a>
    </div>
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-slate-500 border-b border-slate-200">
                <th class="py-2">No. Pendaftaran</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($terbaru as $t)
                <tr class="border-b border-slate-100 last:border-0">
                    <td class="py-2">
                        <a href="{{ route('admin.pendaftaran.show', $t) }}" class="text-brand-600 hover:underline">{{ $t->no_pendaftaran }}</a>
                    </td>
                    <td>{{ $t->calonSiswa->nama_lengkap ?? '-' }}</td>
                    <td>{{ $t->jurusanPilihan1->nama_jurusan ?? '-' }}</td>
                    <td>{{ str($t->status)->headline() }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
