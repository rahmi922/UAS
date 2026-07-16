@extends('layouts.app')

@section('title', $jurusan->exists ? 'Edit Jurusan' : 'Tambah Jurusan')

@section('content')
<div class="max-w-lg mx-auto">
        <h1 class="text-2xl font-bold mb-6">{{ $jurusan->exists ? 'Edit Jurusan' : 'Tambah Jurusan' }}</h1>

    <form method="POST" action="{{ $jurusan->exists ? route('admin.jurusan.update', $jurusan) : route('admin.jurusan.store') }}"
          class="bg-white border border-slate-200 rounded-lg shadow-sm p-8 space-y-4">
        @csrf
        @if ($jurusan->exists) @method('PUT') @endif

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kode Jurusan</label>
            <input type="text" name="kode_jurusan" value="{{ old('kode_jurusan', $jurusan->kode_jurusan) }}" required maxlength="10" class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Jurusan</label>
            <input type="text" name="nama_jurusan" value="{{ old('nama_jurusan', $jurusan->nama_jurusan) }}" required class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Kuota</label>
            <input type="number" name="kuota" value="{{ old('kuota', $jurusan->kuota ?? 0) }}" min="0" required class="w-full border rounded-lg px-3 py-2">
        </div>
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Deskripsi</label>
            <textarea name="deskripsi" rows="3" class="w-full border rounded-lg px-3 py-2">{{ old('deskripsi', $jurusan->deskripsi) }}</textarea>
        </div>
        <label class="flex items-center gap-2 text-sm text-gray-600 pt-1">
            <input type="checkbox" name="is_aktif" value="1" @checked(old('is_aktif', $jurusan->is_aktif ?? true)) class="rounded border-gray-300">
            Jurusan aktif (dibuka untuk pendaftaran)
        </label>

        <button class="bg-gray-600 hover:bg-gray-700 text-white px-6 py-2.5 rounded-lg text-sm font-semibold transition">
            Simpan
        </button>
    </form>
</div>
@endsection
