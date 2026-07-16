@extends('layouts.app')

@section('title', 'Kelola Jurusan')

@section('content')
<div class="flex flex-wrap items-center justify-between gap-4 mb-6">
    <div>
                <h1 class="text-2xl font-bold">Kelola Jurusan</h1>
    </div>
    <a href="{{ route('admin.jurusan.create') }}" class="bg-gray-600 hover:bg-gray-700 text-white px-5 py-2.5 rounded-lg text-xs font-semibold transition">
        + Tambah Jurusan
    </a>
</div>

<div class="bg-white border border-slate-200 rounded-lg shadow-sm overflow-hidden">
    <table class="w-full text-sm">
        <thead>
            <tr class="text-left text-xs font-semibold uppercase text-gray-400 border-b bg-gray-50">
                <th class="py-3 px-6">Kode</th>
                <th>Nama Jurusan</th>
                <th>Kuota</th>
                <th>Pendaftar</th>
                <th>Status</th>
                <th class="px-6">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($jurusans as $j)
                <tr class="border-b last:border-0 hover:bg-gray-50 transition">
                    <td class="py-3 px-6">{{ $j->kode_jurusan }}</td>
                    <td>{{ $j->nama_jurusan }}</td>
                    <td>{{ $j->kuota }}</td>
                    <td>{{ $j->pendaftaran_pilihan1_count }}</td>
                    <td>
                        <span class="text-xs font-semibold px-2 py-1 rounded-lg {{ $j->is_aktif ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-500' }}">
                            {{ $j->is_aktif ? 'Aktif' : 'Nonaktif' }}
                        </span>
                    </td>
                    <td class="px-6 space-x-3">
                        <a href="{{ route('admin.jurusan.edit', $j) }}" class="text-gray-700 font-semibold hover:underline">Edit</a>
                        <form action="{{ route('admin.jurusan.destroy', $j) }}" method="POST" class="inline"
                              onsubmit="return confirm('Hapus jurusan ini?')">
                            @csrf @method('DELETE')
                            <button class="text-red-600 font-semibold hover:underline">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
