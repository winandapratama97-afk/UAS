@extends('layouts.app')

@section('title', 'Laporan & Rekap')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Laporan &amp; Rekap Data</h1>

<div class="grid md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
        <h2 class="font-semibold mb-4">Rekap per Status</h2>
        <table class="w-full text-sm">
            <tbody>
                @forelse ($rekapStatus as $status => $total)
                    <tr class="border-b border-slate-100 last:border-0">
                        <td class="py-2">{{ str($status)->headline() }}</td>
                        <td class="py-2 text-right font-medium">{{ $total }}</td>
                    </tr>
                @empty
                    <tr><td class="py-2 text-slate-400">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
        <h2 class="font-semibold mb-4">Rekap per Gelombang</h2>
        <table class="w-full text-sm">
            <tbody>
                @forelse ($rekapGelombang as $gelombang => $total)
                    <tr class="border-b border-slate-100 last:border-0">
                        <td class="py-2">Gelombang {{ $gelombang }}</td>
                        <td class="py-2 text-right font-medium">{{ $total }}</td>
                    </tr>
                @empty
                    <tr><td class="py-2 text-slate-400">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
    <h2 class="font-semibold mb-4">Rekap per Jurusan</h2>
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-slate-500 border-b border-slate-200">
                <th class="py-2">Jurusan</th>
                <th>Kuota</th>
                <th>Jumlah Pendaftar</th>
                <th>Jumlah Diterima</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rekapPerJurusan as $j)
                <tr class="border-b border-slate-100 last:border-0">
                    <td class="py-2">{{ $j->nama_jurusan }}</td>
                    <td>{{ $j->kuota }}</td>
                    <td>{{ $j->jumlah_pendaftar }}</td>
                    <td>{{ $j->jumlah_diterima }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
