@extends('layouts.app')

@section('title', 'Masuk')

@section('content')
    <div class="max-w-md mx-auto">
        <div class="text-center mb-8">
            <h1 class="text-2xl font-bold">Masuk ke Akun</h1>
            <p class="text-sm text-gray-400 mt-1">Gunakan akun yang terdaftar di sistem PSB SMK Jaya.</p>
        </div>

        <div class="bg-white border border-slate-200 rounded-lg shadow-sm p-8">
            <form method="POST" action="{{ route('login') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                    <input type="email" name="email" value="{{ old('email') }}" required autofocus
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                    <input type="password" name="password" required
                        class="w-full border rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-gray-500">
                </div>
                <label class="flex items-center gap-2 text-sm text-gray-600">
                    <input type="checkbox" name="remember" class="rounded border-gray-300">
                    Ingat saya
                </label>
                <button
                    class="w-full bg-gray-600 hover:bg-gray-700 text-white py-2.5 rounded-lg text-sm font-semibold transition">
                    Masuk
                </button>
            </form>
        </div>

        <p class="text-sm text-gray-600 mt-6 text-center">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-gray-700 font-semibold hover:underline">Daftar di sini</a>
        </p>
    </div>
@endsection
