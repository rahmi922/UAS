@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
    <h1 class="text-2xl font-bold mb-6">Dashboard PSB</h1>

    <div class="grid grid-cols-2 md:grid-cols-6 gap-3 mb-8">
        @foreach ([['label' => 'Total', 'value' => $stats['total'], 'color' => 'text-gray-800'], ['label' => 'Diajukan', 'value' => $stats['diajukan'], 'color' => 'text-gray-800'], ['label' => 'Verifikasi', 'value' => $stats['verifikasi_berkas'], 'color' => 'text-yellow-600'], ['label' => 'Diterima', 'value' => $stats['diterima'], 'color' => 'text-green-600'], ['label' => 'Ditolak', 'value' => $stats['ditolak'], 'color' => 'text-red-600'], ['label' => 'Cadangan', 'value' => $stats['cadangan'], 'color' => 'text-yellow-600']] as $card)
            <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-4">
                <div class="text-2xl font-bold {{ $card['color'] }}">{{ $card['value'] }}</div>
                <div class="text-xs font-semibold text-gray-400 mt-1">{{ $card['label'] }}</div>
            </div>
        @endforeach
    </div>

    <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-6">
        <div class="flex items-center justify-between mb-4">
            <p class="text-xs font-semibold text-gray-400 uppercase">Pendaftar Terbaru</p>
            <a href="{{ route('admin.pendaftaran.index') }}" class="text-sm text-gray-700 font-semibold hover:underline">Lihat
                semua &rarr;</a>
        </div>
        <table class="w-full text-sm">
            <thead>
                <tr class="text-left text-xs font-semibold uppercase text-gray-400 border-b">
                    <th class="py-2">No. Pendaftaran</th>
                    <th>Nama</th>
                    <th>Jurusan</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($terbaru as $t)
                    <tr class="border-b last:border-0 hover:bg-gray-50 transition">
                        <td class="py-3">
                            <a href="{{ route('admin.pendaftaran.show', $t) }}"
                                class="text-gray-700 hover:underline">{{ $t->no_pendaftaran }}</a>
                        </td>
                        <td>{{ $t->calonSiswa->nama_lengkap ?? '-' }}</td>
                        <td>{{ $t->jurusanPilihan1->nama_jurusan ?? '-' }}</td>
                        <td>{{ str($t->status)->headline() }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
@endsection
