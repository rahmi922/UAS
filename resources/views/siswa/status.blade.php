@extends('layouts.app')

@section('title', 'Status Pendaftaran')

@section('content')
@php
    $statusColor = match($pendaftaran->status) {
        'diterima' => 'bg-green-100 text-green-700',
        'ditolak' => 'bg-red-100 text-red-700',
        'cadangan' => 'bg-yellow-100 text-yellow-700',
        'draft' => 'bg-gray-100 text-gray-500',
        default => 'bg-slate-100 text-slate-600 border border-slate-300',
    };
    $jenisBerkasLabel = [
        'pas_foto' => 'Pas Foto', 'skl' => 'SKL (Surat Keterangan Lulus)',
        'ijazah_smp' => 'Ijazah SMP', 'kartu_keluarga' => 'Kartu Keluarga',
    ];
    $berkasStatusColor = fn ($s) => match($s) {
        'diterima' => 'bg-green-100 text-green-700',
        'ditolak' => 'bg-red-100 text-red-700',
        'pending' => 'bg-yellow-100 text-yellow-700',
        default => 'bg-gray-100 text-gray-500',
    };
@endphp

<div class="max-w-2xl mx-auto space-y-5">
    <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-8">
        <div class="flex flex-wrap items-center justify-between gap-3 mb-4">
            <div>
                <p class="text-xs font-semibold text-gray-400 uppercase mb-1">No. Pendaftaran</p>
                <h1 class="text-lg font-bold">{{ $pendaftaran->no_pendaftaran }}</h1>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-lg {{ $statusColor }}">{{ str($pendaftaran->status)->headline() }}</span>
        </div>
        <dl class="grid grid-cols-2 gap-y-3 text-sm border-t pt-4">
            <dt class="text-gray-400">Pilihan Jurusan 1</dt>
            <dd class="font-medium">{{ $pendaftaran->jurusanPilihan1->nama_jurusan ?? '-' }}</dd>
            <dt class="text-gray-400">Pilihan Jurusan 2</dt>
            <dd class="font-medium">{{ $pendaftaran->jurusanPilihan2->nama_jurusan ?? '-' }}</dd>
            <dt class="text-gray-400">Gelombang</dt>
            <dd class="font-medium">{{ $pendaftaran->gelombang }}</dd>
            <dt class="text-gray-400">Tanggal Daftar</dt>
            <dd class="font-medium">{{ \Illuminate\Support\Carbon::parse($pendaftaran->tanggal_daftar)->translatedFormat('d F Y') }}</dd>
        </dl>
        @if ($pendaftaran->catatan_admin)
            <div class="mt-4 text-sm bg-yellow-50 border-l-4 border-yellow-500 p-3">
                <span class="font-semibold">Catatan Admin:</span> {{ $pendaftaran->catatan_admin }}
            </div>
        @endif
    </div>

    <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-8">
        <p class="text-sm font-semibold text-teal-700 mb-3">Status Berkas</p>
        @forelse ($pendaftaran->berkas as $b)
            <div class="flex items-center justify-between py-2.5 border-b last:border-0 text-sm">
                <span>{{ $jenisBerkasLabel[$b->jenis_berkas] ?? $b->jenis_berkas }}</span>
                <span class="text-xs font-semibold px-2 py-1 rounded-lg {{ $berkasStatusColor($b->status_verifikasi) }}">{{ ucfirst($b->status_verifikasi) }}</span>
            </div>
        @empty
            <p class="text-sm text-gray-400">Belum ada berkas.</p>
        @endforelse
        <a href="{{ route('siswa.pendaftaran.upload', $pendaftaran) }}" class="inline-block mt-4 text-sm text-teal-700 font-semibold hover:underline">
            Kelola berkas &rarr;
        </a>
    </div>

    @if ($pendaftaran->nilaiSeleksis->isNotEmpty())
        <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-8">
            <p class="text-sm font-semibold text-teal-700 mb-3">Nilai Seleksi</p>
            @foreach ($pendaftaran->nilaiSeleksis as $n)
                <div class="flex items-center justify-between py-2.5 border-b last:border-0 text-sm">
                    <span>{{ $n->nama_komponen }} ({{ str($n->jenis_nilai)->headline() }})</span>
                    <span class="font-semibold">{{ $n->nilai }}</span>
                </div>
            @endforeach
        </div>
    @endif

    @if ($pendaftaran->pengumuman)
        <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-8">
            <p class="text-sm font-semibold text-teal-700 mb-2">Pengumuman</p>
            <p class="text-sm">
                Status akhir: <span class="font-semibold">{{ str($pendaftaran->pengumuman->status_akhir)->headline() }}</span>
                &middot; {{ \Illuminate\Support\Carbon::parse($pendaftaran->pengumuman->tanggal_pengumuman)->translatedFormat('d F Y') }}
            </p>
            @if ($pendaftaran->pengumuman->keterangan)
                <p class="text-sm text-gray-400 mt-1">{{ $pendaftaran->pengumuman->keterangan }}</p>
            @endif
        </div>
    @endif
</div>
@endsection
