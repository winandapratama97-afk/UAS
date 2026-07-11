@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
<div class="max-w-md mx-auto bg-white border border-slate-200 rounded-xl shadow-sm p-8">
    <h1 class="text-xl font-semibold mb-6">Daftar Akun Calon Siswa</h1>

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Nama Lengkap</label>
            <input type="text" name="name" value="{{ old('name') }}" required autofocus
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-brand-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">NISN</label>
            <input type="text" name="nisn" value="{{ old('nisn') }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-brand-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-brand-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-brand-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Konfirmasi Password</label>
            <input type="password" name="password_confirmation" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-brand-500 focus:outline-none">
        </div>
        <button class="w-full bg-brand-600 hover:bg-brand-700 text-white py-2.5 rounded-lg font-medium">
            Buat Akun
        </button>
    </form>

    <p class="text-sm text-slate-500 mt-6 text-center">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-brand-600 font-medium hover:underline">Masuk di sini</a>
    </p>
</div>
@endsection
