@extends('layouts.app')

@section('title', 'Formulir Pendaftaran')

@section('content')
<div class="max-w-2xl mx-auto bg-white border border-slate-200 rounded-xl shadow-sm p-8">
    <h1 class="text-xl font-semibold mb-1">Formulir Pendaftaran</h1>
    <p class="text-sm text-slate-500 mb-6">Lengkapi biodata dan pilihan jurusan kamu.</p>

    <form method="POST" action="{{ route('siswa.pendaftaran.store') }}" class="space-y-5">
        @csrf

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Jenis Kelamin</label>
                <select name="jenis_kelamin" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Pilih</option>
                    <option value="L" @selected(old('jenis_kelamin', $calonSiswa->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
                    <option value="P" @selected(old('jenis_kelamin', $calonSiswa->jenis_kelamin ?? '') === 'P')>Perempuan</option>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tempat Lahir</label>
                <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $calonSiswa->tempat_lahir ?? '') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $calonSiswa->tanggal_lahir ?? '') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">No. HP</label>
                <input type="text" name="no_hp" value="{{ old('no_hp', $calonSiswa->no_hp ?? '') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Alamat</label>
            <textarea name="alamat" rows="2" class="w-full rounded-lg border border-slate-300 px-3 py-2">{{ old('alamat', $calonSiswa->alamat ?? '') }}</textarea>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Asal Sekolah</label>
            <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah', $calonSiswa->asal_sekolah ?? '') }}"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2">
        </div>

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Nama Ayah</label>
                <input type="text" name="nama_ayah" value="{{ old('nama_ayah', $calonSiswa->nama_ayah ?? '') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Nama Ibu</label>
                <input type="text" name="nama_ibu" value="{{ old('nama_ibu', $calonSiswa->nama_ibu ?? '') }}"
                       class="w-full rounded-lg border border-slate-300 px-3 py-2">
            </div>
        </div>

        <hr class="border-slate-200">

        <div class="grid md:grid-cols-2 gap-4">
            <div>
                <label class="block text-sm font-medium mb-1">Pilihan Jurusan 1</label>
                <select name="jurusan_pilihan_1_id" required class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Pilih Jurusan</option>
                    @foreach ($jurusans as $j)
                        <option value="{{ $j->id }}" @selected(old('jurusan_pilihan_1_id') == $j->id)>{{ $j->nama_jurusan }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Pilihan Jurusan 2 (opsional)</label>
                <select name="jurusan_pilihan_2_id" class="w-full rounded-lg border border-slate-300 px-3 py-2">
                    <option value="">Pilih Jurusan</option>
                    @foreach ($jurusans as $j)
                        <option value="{{ $j->id }}" @selected(old('jurusan_pilihan_2_id') == $j->id)>{{ $j->nama_jurusan }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Gelombang</label>
            <input type="text" name="gelombang" value="{{ old('gelombang', '1') }}" required
                   class="w-full md:w-40 rounded-lg border border-slate-300 px-3 py-2">
        </div>

        <button class="bg-brand-600 hover:bg-brand-700 text-white px-6 py-2.5 rounded-lg font-medium">
            Simpan &amp; Lanjut Upload Berkas
        </button>
    </form>
</div>
@endsection
