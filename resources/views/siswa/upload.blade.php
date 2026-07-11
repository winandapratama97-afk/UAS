@extends('layouts.app')

@section('title', 'Upload Berkas')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="mb-6">
        <h1 class="text-xl font-semibold mb-1">Upload Berkas</h1>
        <p class="text-sm text-slate-500">
            No. Pendaftaran: <span class="font-medium text-slate-700">{{ $pendaftaran->no_pendaftaran }}</span>
            &middot; Unggah keempat berkas berikut satu per satu.
        </p>
    </div>

    <div class="space-y-4">
        @foreach ($jenisBerkas as $key => $label)
            @php
                $existing = $pendaftaran->berkas->firstWhere('jenis_berkas', $key);
                $badge = match($existing?->status_verifikasi) {
                    'diterima' => 'bg-emerald-100 text-emerald-700',
                    'ditolak' => 'bg-red-100 text-red-700',
                    'pending' => 'bg-amber-100 text-amber-700',
                    default => null,
                };
            @endphp
            <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-6">
                <div class="flex items-center justify-between mb-3">
                    <h2 class="font-semibold text-sm">{{ $label }}</h2>
                    @if ($existing)
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full {{ $badge }}">
                            {{ ucfirst($existing->status_verifikasi) }}
                        </span>
                    @else
                        <span class="text-xs font-medium px-2.5 py-1 rounded-full bg-slate-100 text-slate-500">
                            Belum diunggah
                        </span>
                    @endif
                </div>

                @if ($existing)
                    <p class="text-xs text-slate-500 mb-3">
                        File saat ini: <a href="{{ asset('storage/'.$existing->file_path) }}" target="_blank" class="text-brand-600 hover:underline">lihat file</a>
                        @if ($existing->status_verifikasi === 'ditolak' && $existing->catatan_verifikasi)
                            <br>Catatan admin: {{ $existing->catatan_verifikasi }}
                        @endif
                    </p>
                @endif

                <form method="POST" action="{{ route('siswa.pendaftaran.upload.store', $pendaftaran) }}"
                      enctype="multipart/form-data" class="flex flex-col sm:flex-row gap-3">
                    @csrf
                    <input type="hidden" name="jenis_berkas" value="{{ $key }}">
                    <input type="file" name="file" required
                           class="flex-1 text-sm rounded-lg border border-slate-300 px-3 py-2 file:mr-3 file:rounded-md file:border-0 file:bg-brand-50 file:text-brand-700 file:px-3 file:py-1.5">
                    <button class="bg-brand-600 hover:bg-brand-700 text-white px-4 py-2 rounded-lg text-sm font-medium whitespace-nowrap">
                        {{ $existing ? 'Ganti File' : 'Unggah' }}
                    </button>
                </form>
                <p class="text-xs text-slate-400 mt-2">Format PDF/JPG/PNG, maks. 2MB.</p>
            </div>
        @endforeach
    </div>

    <a href="{{ route('siswa.pendaftaran.status', $pendaftaran) }}"
       class="inline-block mt-6 text-sm text-brand-600 font-medium hover:underline">
        Lihat status pendaftaran &rarr;
    </a>
</div>
@endsection
