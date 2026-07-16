@extends('layouts.app')

@section('title', 'Dashboard Siswa')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
        <p class="text-xs font-semibold text-gray-400 uppercase mb-1">Dashboard Siswa</p>
        <h1 class="text-2xl font-bold">Halo, {{ $calonSiswa->nama_lengkap ?? auth()->user()->name }}</h1>
    </div>
    <a href="{{ route('siswa.pendaftaran.create') }}"
       class="bg-teal-600 hover:bg-teal-700 text-white px-5 py-2.5 rounded-lg text-sm font-semibold transition">
        + Formulir Baru
    </a>
</div>

@if ($pendaftarans->isEmpty())
    <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-14 text-center">
        <p class="text-lg text-gray-700 mb-1">Belum ada pendaftaran</p>
        <p class="text-sm text-gray-400">Klik "Formulir Baru" di atas untuk mulai mendaftar.</p>
    </div>
@else
    <div class="grid gap-4">
        @foreach ($pendaftarans as $p)
            @php
                $statusColor = match($p->status) {
                    'diterima' => 'bg-green-100 text-green-700',
                    'ditolak' => 'bg-red-100 text-red-700',
                    'cadangan' => 'bg-yellow-100 text-yellow-700',
                    'draft' => 'bg-gray-100 text-gray-500',
                    default => 'bg-slate-100 text-slate-600 border border-slate-300',
                };
            @endphp
            <a href="{{ route('siswa.pendaftaran.status', $p) }}"
               class="block bg-white border border-slate-200 rounded-lg shadow-sm p-6 hover:border-teal-500 transition">
                <div class="flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <div class="font-semibold text-gray-900">{{ $p->no_pendaftaran }}</div>
                        <div class="text-sm text-gray-600 mt-1">
                            {{ $p->jurusanPilihan1->nama_jurusan ?? '-' }} &middot; Gelombang {{ $p->gelombang }}
                        </div>
                    </div>
                    <span class="text-xs font-semibold px-2.5 py-1 rounded-lg {{ $statusColor }}">{{ str($p->status)->headline() }}</span>
                </div>
            </a>
        @endforeach
    </div>
@endif
@endsection
