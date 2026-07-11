@extends('layouts.app')

@section('title', 'Kelola Jurusan')

@section('content')
<div class="flex items-center justify-between mb-6">
    <h1 class="text-2xl font-semibold">Kelola Jurusan</h1>
    <a href="{{ route('admin.jurusan.create') }}" class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg text-sm font-medium">
        + Tambah Jurusan
    </a>
</div>

<div class="bg-white border border-slate-200 rounded-xl shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-slate-50">
            <tr class="text-left text-slate-500">
                <th class="py-3 px-4">Kode</th>
                <th>Nama Jurusan</th>
                <th>Kuota</th>
                <th>Pendaftar</th>
                <th>Status</th>
                <th class="px-4">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jurusans as $j)
                <tr class="border-t border-slate-100">
                    <td class="py-3 px-4">{{ $j->kode_jurusan }}</td>
                    <td>{{ $j->nama_jurusan }}</td>
                    <td>{{ $j->kuota }}</td>
                    <td>{{ $j->pendaftaran_pilihan1_count }}</td>
                    <td>
                        <span class="text-xs px-2 py-1 rounded-full {{ $j->is_aktif ? 'bg-emerald-100 text-emerald-700' : 'bg-slate-100 text-slate-500' }}">
                            {{ $j->is_aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-4 space-x-3">
                        <a href="{{ route('admin.jurusan.edit', $j) }}" class="text-brand-600 hover:underline">Edit</a>
                        <form action="{{ route('admin.jurusan.destroy', $j) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus jurusan ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
