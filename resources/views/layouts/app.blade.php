<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'PSB SMK Jaya')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            50: '#eef6ff', 100: '#d9ebff', 500: '#2563eb',
                            600: '#1d4ed8', 700: '#1e40af',
                        },
                    },
                },
            },
        }
    </script>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">

    <nav class="bg-brand-700 text-white shadow">
        <div class="max-w-6xl mx-auto px-4 flex items-center justify-between h-14">
            <a href="{{ route('home') }}" class="font-semibold tracking-wide">PSB &middot; SMK Jaya</a>
            <div class="flex items-center gap-4 text-sm">
                @auth
                    @if (auth()->user()->role === 'calon_siswa')
                        <a href="{{ route('siswa.dashboard') }}" class="hover:text-brand-100">Dashboard</a>
                    @else
                        <a href="{{ route('admin.dashboard') }}" class="hover:text-brand-100">Dashboard</a>
                        <a href="{{ route('admin.pendaftaran.index') }}" class="hover:text-brand-100">Pendaftar</a>
                        <a href="{{ route('admin.jurusan.index') }}" class="hover:text-brand-100">Jurusan</a>
                        <a href="{{ route('admin.laporan') }}" class="hover:text-brand-100">Laporan</a>
                    @endif
                    <span class="text-brand-100">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="bg-brand-600 hover:bg-brand-500 px-3 py-1.5 rounded-md">Keluar</button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hover:text-brand-100">Masuk</a>
                    <a href="{{ route('register') }}" class="bg-white text-brand-700 px-3 py-1.5 rounded-md font-medium hover:bg-brand-50">Daftar</a>
                @endauth
            </div>
        </div>
    </nav>

    <main class="flex-1 max-w-6xl w-full mx-auto px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-800 px-4 py-3 text-sm">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-6 rounded-lg bg-red-50 border border-red-200 text-red-800 px-4 py-3 text-sm">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="text-center text-xs text-slate-400 py-6">
        &copy; {{ date('Y') }} SMK Jaya &mdash; Sistem Penerimaan Siswa Baru
    </footer>
</body>
</html>
