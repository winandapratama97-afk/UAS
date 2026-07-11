@extends('layouts.app')

@section('title', 'Data Pendaftar')

@section('content')
<h1 class="text-2xl font-semibold mb-6">Data Pendaftar</h1>

<form method="GET" class="flex flex-wrap gap-3 mb-6">
    <select name="status" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" onchange="this.form.submit()">
        <option value="">Semua Status</option>
        @foreach (['draft','diajukan','verifikasi_berkas','seleksi','diterima','ditolak','cadangan'] as $s)
            <option value="{{ $s }}" @selected(request('status') === $s)>{{ str($s)->headline() }}</option>
        @endforeach
    </select>
    <select name="jurusan_id" class="rounded-lg border border-slate-300 px-3 py-2 text-sm" onchange="this.form.submit()">
        <option value="">Semua Jurusan</option>
        @foreach ($jurusans as $j)
            <option value="{{ $j->id }}" @selected(request('jurusan_id') == $j->id)>{{ $j->nama_jurusan }}</option>
        @endforeach
    </select>
</form>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50">
            <tr class="text-left text-slate-500">
                <th class="py-3 px-4">No. Pendaftaran</th>
                <th>Nama</th>
                <th>Jurusan</th>
                <th>Gelombang</th>
                <th>Status</th>
                <th class="px-4">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($pendaftarans as $p)
                <tr class="border-t border-slate-100">
                    <td class="py-3 px-4">{{ $p->no_pendaftaran }}</td>
                    <td>{{ $p->calonSiswa->nama_lengkap ?? '-' }}</td>
                    <td>{{ $p->jurusanPilihan1->nama_jurusan ?? '-' }}</td>
                    <td>{{ $p->gelombang }}</td>
                    <td>{{ str($p->status)->headline() }}</td>
                    <td class="px-4">
                        <a href="{{ route('admin.pendaftaran.show', $p) }}" class="text-brand-600 hover:underline">Kelola</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="py-6 text-center text-slate-400">Belum ada data.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

<div class="mt-4">{{ $pendaftarans->links() }}</div>
@endsection
