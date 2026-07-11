@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
<div class="max-w-md mx-auto bg-white border border-slate-200 rounded-xl shadow-sm p-8">
    <h1 class="text-xl font-semibold mb-6">Masuk ke Akun</h1>

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf
        <div>
            <label class="block text-sm font-medium mb-1">Email</label>
            <input type="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-brand-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-sm font-medium mb-1">Password</label>
            <input type="password" name="password" required
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 focus:ring-2 focus:ring-brand-500 focus:outline-none">
        </div>
        <label class="flex items-center gap-2 text-sm text-slate-500">
            <input type="checkbox" name="remember" class="rounded border-slate-300">
            Ingat saya
        </label>
        <button class="w-full bg-brand-600 hover:bg-brand-700 text-white py-2.5 rounded-lg font-medium">
            Masuk
        </button>
    </form>

    <p class="text-sm text-slate-500 mt-6 text-center">
        Belum punya akun?
        <a href="{{ route('register') }}" class="text-brand-600 font-medium hover:underline">Daftar di sini</a>
    </p>
</div>
@endsection
