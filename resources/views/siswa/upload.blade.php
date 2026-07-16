@extends('layouts.app')

@section('title', 'Upload Berkas')

@section('content')
<div class="max-w-2xl mx-auto">
    <p class="text-xs font-semibold text-gray-400 uppercase mb-1">Langkah 2 dari 2</p>
    <h1 class="text-2xl font-bold mb-1">Upload Berkas</h1>
    <p class="text-sm text-gray-400 mb-6">
        No. Pendaftaran
        <span class="font-medium text-gray-700">{{ $pendaftaran->no_pendaftaran }}</span>
        &middot; pilih semua berkas lalu unggah sekali klik.
    </p>

    <form method="POST" action="{{ route('siswa.pendaftaran.upload.store', $pendaftaran) }}"
          enctype="multipart/form-data" class="bg-white border border-slate-200 rounded-lg shadow-sm p-8">
        @csrf

        <div class="divide-y">
            @foreach ($jenisBerkas as $key => $label)
                @php
                    $existing = $pendaftaran->berkas->firstWhere('jenis_berkas', $key);
                    $statusColor = match($existing?->status_verifikasi) {
                        'diterima' => 'bg-green-100 text-green-700',
                        'ditolak' => 'bg-red-100 text-red-700',
                        'pending' => 'bg-yellow-100 text-yellow-700',
                        default => 'bg-gray-100 text-gray-500',
                    };
                @endphp
                <div class="py-4 first:pt-0 last:pb-0">
                    <div class="flex flex-wrap items-center justify-between gap-2 mb-2">
                        <h2 class="font-semibold text-sm">{{ $label }}</h2>
                        @if ($existing)
                            <span class="text-xs font-semibold px-2 py-1 rounded-lg {{ $statusColor }}">{{ ucfirst($existing->status_verifikasi) }}</span>
                        @else
                            <span class="text-xs text-gray-400">Belum diunggah</span>
                        @endif
                    </div>

                    @if ($existing)
                        <p class="text-xs text-gray-400 mb-2">
                            File saat ini: <a href="{{ asset('storage/'.$existing->file_path) }}" target="_blank" class="text-teal-700 hover:underline">lihat file</a>
                            @if ($existing->status_verifikasi === 'ditolak' && $existing->catatan_verifikasi)
                                <br>Catatan admin: {{ $existing->catatan_verifikasi }}
                            @endif
                        </p>
                    @endif

                    <input type="file" name="files[{{ $key }}]"
                           class="w-full text-sm text-gray-600 file:mr-3 file:px-3 file:py-1.5 file:rounded file:border-0 file:bg-teal-600 file:text-white file:text-xs file:font-semibold file:cursor-pointer">
                </div>
            @endforeach
        </div>

        <p class="text-xs text-gray-400 mt-5">Format PDF / JPG / PNG &middot; maks 2MB per berkas</p>

        <button class="mt-4 w-full bg-teal-600 hover:bg-teal-700 text-white py-3 rounded-lg text-sm font-semibold transition">
            Unggah Semua Berkas
        </button>
    </form>

    <a href="{{ route('siswa.pendaftaran.status', $pendaftaran) }}"
       class="inline-block mt-6 text-sm text-teal-700 font-semibold hover:underline">
        Lihat status pendaftaran &rarr;
    </a>
</div>
@endsection
