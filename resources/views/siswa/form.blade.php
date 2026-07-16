@extends('layouts.app')

@section('title', 'Formulir Pendaftaran')

@section('content')
<div class="max-w-2xl mx-auto">
    <p class="text-xs font-semibold text-gray-400 uppercase mb-1">Langkah 1 dari 2</p>
    <h1 class="text-2xl font-bold mb-1">Formulir Pendaftaran</h1>
    <p class="text-sm text-gray-400 mb-6">Lengkapi biodata dan pilihan jurusan kamu.</p>

    <form method="POST" action="{{ route('siswa.pendaftaran.store') }}" class="bg-white border border-slate-200 rounded-lg shadow-sm p-8 space-y-6">
        @csrf

        <div>
            <p class="text-sm font-semibold text-teal-700 mb-3">Data Diri</p>
            <div class="grid md:grid-cols-2 gap-x-6 gap-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Jenis Kelamin</label>
                    <select name="jenis_kelamin" required class="w-full border rounded-lg px-3 py-2">
                        <option value="">Pilih</option>
                        <option value="L" @selected(old('jenis_kelamin', $calonSiswa->jenis_kelamin ?? '') === 'L')>Laki-laki</option>
                        <option value="P" @selected(old('jenis_kelamin', $calonSiswa->jenis_kelamin ?? '') === 'P')>Perempuan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label>
                    <input type="text" name="no_hp" value="{{ old('no_hp', $calonSiswa->no_hp ?? '') }}" class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tempat Lahir</label>
                    <input type="text" name="tempat_lahir" value="{{ old('tempat_lahir', $calonSiswa->tempat_lahir ?? '') }}" class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Lahir</label>
                    <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $calonSiswa->tanggal_lahir ?? '') }}" class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
                <textarea name="alamat" rows="2" class="w-full border rounded-lg px-3 py-2">{{ old('alamat', $calonSiswa->alamat ?? '') }}</textarea>
            </div>
            <div class="mt-4">
                <label class="block text-sm font-medium text-gray-700 mb-1">Asal Sekolah</label>
                <input type="text" name="asal_sekolah" value="{{ old('asal_sekolah', $calonSiswa->asal_sekolah ?? '') }}" class="w-full border rounded-lg px-3 py-2">
            </div>
            <div class="grid md:grid-cols-2 gap-x-6 gap-y-4 mt-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ayah</label>
                    <input type="text" name="nama_ayah" value="{{ old('nama_ayah', $calonSiswa->nama_ayah ?? '') }}" class="w-full border rounded-lg px-3 py-2">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Ibu</label>
                    <input type="text" name="nama_ibu" value="{{ old('nama_ibu', $calonSiswa->nama_ibu ?? '') }}" class="w-full border rounded-lg px-3 py-2">
                </div>
            </div>
        </div>

        <div class="border-t pt-6">
            <p class="text-sm font-semibold text-teal-700 mb-3">Pilihan Jurusan</p>
            <div class="grid md:grid-cols-2 gap-x-6 gap-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilihan 1</label>
                    <select name="jurusan_pilihan_1_id" required class="w-full border rounded-lg px-3 py-2">
                        <option value="">Pilih Jurusan</option>
                        @foreach ($jurusans as $j)
                            <option value="{{ $j->id }}" @selected(old('jurusan_pilihan_1_id') == $j->id)>{{ $j->nama_jurusan }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Pilihan 2 (opsional)</label>
                    <select name="jurusan_pilihan_2_id" class="w-full border rounded-lg px-3 py-2">
                        <option value="">Pilih Jurusan</option>
                        @foreach ($jurusans as $j)
                            <option value="{{ $j->id }}" @selected(old('jurusan_pilihan_2_id') == $j->id)>{{ $j->nama_jurusan }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
            <div class="mt-4 max-w-[10rem]">
                <label class="block text-sm font-medium text-gray-700 mb-1">Gelombang</label>
                <input type="text" name="gelombang" value="{{ old('gelombang', '1') }}" required class="w-full border rounded-lg px-3 py-2">
            </div>
        </div>

        <button class="bg-teal-600 hover:bg-teal-700 text-white px-6 py-3 rounded-lg text-sm font-semibold transition">
            Simpan &amp; Lanjut Upload Berkas &rarr;
        </button>
    </form>
</div>
@endsection
