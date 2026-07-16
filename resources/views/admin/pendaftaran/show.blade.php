@extends('layouts.app')

@section('title', 'Detail Pendaftar')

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
@endphp

<a href="{{ route('admin.pendaftaran.index') }}" class="text-sm text-gray-700 font-semibold hover:underline">&larr; Kembali</a>

<div class="flex flex-wrap items-center justify-between gap-3 mt-3 mb-6">
    <div>
        <p class="text-xs font-semibold text-gray-400 uppercase mb-1">Detail Pendaftar</p>
        <h1 class="text-xl font-bold">{{ $pendaftaran->no_pendaftaran }}</h1>
    </div>
    <span class="text-xs font-semibold px-2.5 py-1 rounded-lg {{ $statusColor }}">{{ str($pendaftaran->status)->headline() }}</span>
</div>

<div class="grid lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1 space-y-6">
        <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-6">
            <p class="text-sm font-semibold text-gray-700 mb-3">Biodata</p>
            <dl class="text-sm space-y-2">
                <div class="flex justify-between"><dt class="text-gray-400">Nama</dt><dd class="font-medium">{{ $pendaftaran->calonSiswa->nama_lengkap }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">NISN</dt><dd class="font-medium">{{ $pendaftaran->calonSiswa->nisn }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">Asal Sekolah</dt><dd class="font-medium">{{ $pendaftaran->calonSiswa->asal_sekolah ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">No. HP</dt><dd class="font-medium">{{ $pendaftaran->calonSiswa->no_hp ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">Pilihan 1</dt><dd class="font-medium">{{ $pendaftaran->jurusanPilihan1->nama_jurusan ?? '-' }}</dd></div>
                <div class="flex justify-between"><dt class="text-gray-400">Pilihan 2</dt><dd class="font-medium">{{ $pendaftaran->jurusanPilihan2->nama_jurusan ?? '-' }}</dd></div>
            </dl>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-6">
            <p class="text-sm font-semibold text-gray-700 mb-3">Pengumuman</p>
            <form method="POST" action="{{ route('admin.pendaftaran.pengumuman', $pendaftaran) }}" class="space-y-3">
                @csrf
                <select name="status_akhir" required class="w-full border rounded-lg px-3 py-2 text-sm">
                    <option value="">Pilih hasil akhir</option>
                    <option value="lulus" @selected(optional($pendaftaran->pengumuman)->status_akhir === 'lulus')>Lulus</option>
                    <option value="tidak_lulus" @selected(optional($pendaftaran->pengumuman)->status_akhir === 'tidak_lulus')>Tidak Lulus</option>
                    <option value="cadangan" @selected(optional($pendaftaran->pengumuman)->status_akhir === 'cadangan')>Cadangan</option>
                </select>
                <input type="date" name="tanggal_pengumuman" required
                       value="{{ optional($pendaftaran->pengumuman)->tanggal_pengumuman ?? now()->toDateString() }}"
                       class="w-full border rounded-lg px-3 py-2 text-sm">
                <textarea name="keterangan" rows="2" placeholder="Keterangan (opsional)"
                          class="w-full border rounded-lg px-3 py-2 text-sm">{{ optional($pendaftaran->pengumuman)->keterangan }}</textarea>
                <button class="w-full bg-gray-600 hover:bg-gray-700 text-white py-2.5 rounded-lg text-xs font-semibold transition">
                    Simpan Pengumuman
                </button>
            </form>
        </div>
    </div>

    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-6">
            <p class="text-sm font-semibold text-gray-700 mb-3">Verifikasi Berkas</p>
            @forelse ($pendaftaran->berkas as $b)
                <div class="border rounded-lg p-4 mb-3 last:mb-0">
                    <div class="flex items-center justify-between mb-2">
                        <span class="font-medium text-sm">{{ $jenisBerkasLabel[$b->jenis_berkas] ?? $b->jenis_berkas }}</span>
                        <a href="{{ asset('storage/'.$b->file_path) }}" target="_blank" class="text-xs text-gray-700 font-semibold hover:underline">Lihat File</a>
                    </div>
                    <form method="POST" action="{{ route('admin.berkas.verifikasi', $b) }}" class="flex flex-wrap items-center gap-2">
                        @csrf
                        <select name="status_verifikasi" class="border rounded-lg px-2 py-1.5 text-xs max-w-[8rem]">
                            <option value="diterima" @selected($b->status_verifikasi === 'diterima')>Diterima</option>
                            <option value="ditolak" @selected($b->status_verifikasi === 'ditolak')>Ditolak</option>
                        </select>
                        <input type="text" name="catatan_verifikasi" placeholder="Catatan (opsional)" value="{{ $b->catatan_verifikasi }}"
                               class="border rounded-lg px-2 py-1.5 text-xs flex-1 min-w-[10rem]">
                        <button class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-1.5 rounded-lg text-xs font-semibold transition">
                            Update
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-sm text-gray-400">Belum ada berkas diunggah.</p>
            @endforelse
        </div>

        <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-6">
            <p class="text-sm font-semibold text-gray-700 mb-3">Nilai Seleksi</p>

            @if ($pendaftaran->nilaiSeleksis->isNotEmpty())
                <table class="w-full text-sm mb-4">
                    <thead>
                        <tr class="text-left text-xs font-semibold uppercase text-gray-400 border-b">
                            <th class="py-2">Jenis</th><th>Komponen</th><th>Nilai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pendaftaran->nilaiSeleksis as $n)
                            <tr class="border-b last:border-0">
                                <td class="py-2">{{ str($n->jenis_nilai)->headline() }}</td>
                                <td>{{ $n->nama_komponen }}</td>
                                <td class="font-semibold">{{ $n->nilai }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @endif

            <form method="POST" action="{{ route('admin.pendaftaran.nilai', $pendaftaran) }}" class="flex flex-wrap gap-3 items-end">
                @csrf
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Jenis</label>
                    <select name="jenis_nilai" required class="border rounded-lg px-3 py-2 text-sm">
                        <option value="rapor">Rapor</option>
                        <option value="tes_tulis">Tes Tulis</option>
                        <option value="wawancara">Wawancara</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Komponen</label>
                    <input type="text" name="nama_komponen" required placeholder="cth: Matematika" class="border rounded-lg px-3 py-2 text-sm">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1">Nilai</label>
                    <input type="number" step="0.01" min="0" max="100" name="nilai" required class="border rounded-lg px-3 py-2 text-sm w-24">
                </div>
                <button class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded-lg text-xs font-semibold transition">
                    Tambah Nilai
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
