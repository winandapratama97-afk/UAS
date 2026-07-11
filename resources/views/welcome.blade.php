@extends('layouts.app')

@section('title', 'PSB SMK Jaya')

@section('content')
<div class="text-center py-16">
    <h1 class="text-3xl md:text-4xl font-bold text-slate-800">Penerimaan Siswa Baru</h1>
    <p class="mt-2 text-lg text-brand-700 font-medium">SMK Jaya &mdash; Tahun Ajaran Baru</p>
    <p class="mt-4 text-slate-500 max-w-xl mx-auto">
        Daftar secara online, unggah berkas persyaratan, dan pantau status seleksi kamu
        langsung dari sistem ini.
    </p>
    <div class="mt-8 flex justify-center gap-4">
        <a href="{{ route('register') }}" class="bg-brand-600 hover:bg-brand-700 text-white px-6 py-3 rounded-lg font-medium shadow">
            Daftar Sekarang
        </a>
        <a href="{{ route('login') }}" class="bg-white border border-slate-300 hover:bg-slate-100 px-6 py-3 rounded-lg font-medium">
            Sudah Punya Akun
        </a>
    </div>
</div>

<div class="grid md:grid-cols-3 gap-6 mt-8">
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <div class="text-brand-600 font-semibold mb-1">1. Isi Formulir</div>
        <p class="text-sm text-slate-500">Lengkapi biodata, asal sekolah, dan pilihan jurusan.</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <div class="text-brand-600 font-semibold mb-1">2. Upload Berkas</div>
        <p class="text-sm text-slate-500">Unggah pas foto, SKL, ijazah SMP, dan KK.</p>
    </div>
    <div class="bg-white rounded-xl border border-slate-200 p-6 shadow-sm">
        <div class="text-brand-600 font-semibold mb-1">3. Pantau Hasil</div>
        <p class="text-sm text-slate-500">Cek status verifikasi, nilai seleksi, dan pengumuman kelulusan.</p>
    </div>
</div>
@endsection
