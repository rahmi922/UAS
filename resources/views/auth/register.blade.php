@extends('layouts.app')

@section('title', 'Daftar Akun')

@section('content')
    <div class="max-w-md mx-auto">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold">Daftar Akun Calon Siswa</h1>
            <p class="text-sm text-gray-400 mt-1">Satu akun untuk mengisi formulir dan memantau seleksi.</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-8">
            <form method="POST" action="{{ route('register') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                    <input type="text" name="name" value="{{ old('name') }}" required autofocus
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">NISN</label>
                    <input type="text" name="nisn" value="{{ old('nisn') }}" required
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-500">
                </div>
                <div class="grid grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="password" required
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">Konfirmasi</label>
                        <input type="password" name="password_confirmation" required
                            class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-500">
                    </div>
                </div>
                <button
                    class="w-full bg-gray-600 hover:bg-gray-700 text-white py-2.5 rounded-lg text-sm font-semibold transition">
                    Buat Akun
                </button>
            </form>
        </div>

        <p class="text-sm text-gray-600 mt-6 text-center">
            Sudah punya akun?
            <a href="{{ route('login') }}" class="text-gray-700 font-semibold hover:underline">Masuk di sini</a>
        </p>
    </div>
@endsection
