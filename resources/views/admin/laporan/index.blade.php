@extends('layouts.app')

@section('title', 'Laporan & Rekap')

@section('content')
<h1 class="text-2xl font-bold mb-6">Laporan &amp; Rekap Data</h1>

<div class="grid md:grid-cols-2 gap-6 mb-6">
    <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-6">
        <p class="text-sm font-semibold text-gray-700 mb-3">Rekap per Status</p>
        <table class="w-full text-sm">
            <tbody>
                @forelse ($rekapStatus as $status => $total)
                    <tr class="border-b last:border-0">
                        <td class="py-2.5">{{ str($status)->headline() }}</td>
                        <td class="py-2.5 text-right font-semibold">{{ $total }}</td>
                    </tr>
                @empty
                    <tr><td class="py-2.5 text-gray-400">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-6">
        <p class="text-sm font-semibold text-gray-700 mb-3">Rekap per Gelombang</p>
        <table class="w-full text-sm">
            <tbody>
                @forelse ($rekapGelombang as $gelombang => $total)
                    <tr class="border-b last:border-0">
                        <td class="py-2.5">Gelombang {{ $gelombang }}</td>
                        <td class="py-2.5 text-right font-semibold">{{ $total }}</td>
                    </tr>
                @empty
                    <tr><td class="py-2.5 text-gray-400">Belum ada data.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="bg-white border border-slate-200 rounded-lg shadow-sm p-6">
    <p class="text-sm font-semibold text-gray-700 mb-3">Rekap per Jurusan</p>
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-xs font-semibold uppercase text-gray-400 border-b">
                <th class="py-2">Jurusan</th>
                <th>Kuota</th>
                <th>Jumlah Pendaftar</th>
                <th>Jumlah Diterima</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($rekapPerJurusan as $j)
                <tr class="border-b last:border-0">
                    <td class="py-2.5">{{ $j->nama_jurusan }}</td>
                    <td>{{ $j->kuota }}</td>
                    <td>{{ $j->jumlah_pendaftar }}</td>
                    <td>{{ $j->jumlah_diterima }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
