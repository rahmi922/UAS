@extends('layouts.app')

@section('title', 'PSB SMK Jaya')

@section('content')
    <div
        class="rounded-2xl bg-gradient-to-br from-gray-600 to-cyan-700 text-white px-6 py-10 md:px-10 md:py-14 mb-10 shadow-md">
        <p class="text-xs font-semibold text-teal-100 uppercase mb-2 tracking-wide">Tahun Ajaran Baru Dibuka</p>
        <h1 class="text-2xl md:text-4xl font-bold leading-snug max-w-2xl">
            Penerimaan Siswa Baru SMK Jaya
        </h1>
        <p class="mt-3 text-teal-50 max-w-xl">
            Isi formulir, unggah berkas persyaratan, lalu pantau hasil seleksi secara online.
        </p>
        <div class="mt-6 flex flex-wrap gap-3">
            <a href="{{ route('register') }}"
                class="bg-white text-teal-800 hover:bg-teal-50 px-5 py-2.5 rounded-full text-sm font-semibold shadow-sm transition">
                Daftar Sekarang
            </a>
            <a href="{{ route('login') }}"
                class="border border-white/50 hover:bg-white/10 px-5 py-2.5 rounded-full text-sm font-semibold transition">
                Sudah Punya Akun
            </a>
        </div>
    </div>

    <p class="text-xs font-semibold text-teal-700 uppercase mb-4 tracking-wide">Alur Pendaftaran</p>
    <div class="grid md:grid-cols-3 gap-4">
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <span
                class="inline-flex w-9 h-9 rounded-full bg-teal-100 text-teal-700 font-bold items-center justify-center mb-3">1</span>
            <p class="font-semibold text-slate-800 mb-1">Isi Formulir</p>
            <p class="text-slate-500 text-sm">Lengkapi biodata, asal sekolah, dan dua pilihan jurusan.</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <span
                class="inline-flex w-9 h-9 rounded-full bg-teal-100 text-teal-700 font-bold items-center justify-center mb-3">2</span>
            <p class="font-semibold text-slate-800 mb-1">Unggah Berkas</p>
            <p class="text-slate-500 text-sm">Kirim pas foto, SKL, ijazah SMP, dan KK dalam satu langkah.</p>
        </div>
        <div class="bg-white border border-slate-200 rounded-xl shadow-sm p-5">
            <span
                class="inline-flex w-9 h-9 rounded-full bg-teal-100 text-teal-700 font-bold items-center justify-center mb-3">3</span>
            <p class="font-semibold text-slate-800 mb-1">Pantau Hasil</p>
            <p class="text-slate-500 text-sm">Cek status verifikasi, nilai seleksi, dan pengumuman kelulusan.</p>
        </div>
    </div>
@endsection
