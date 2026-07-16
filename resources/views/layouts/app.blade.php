<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem PSB') - SMK Jaya</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50/40 text-slate-700 text-sm">

    @auth
        <header class="bg-gradient-to-r from-gray-700 to-cyan-700 text-white shadow-md sticky top-0 z-10">
            <div class="max-w-6xl mx-auto px-4 md:px-6">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center gap-2">

                        <div>
                            <p class="font-bold leading-tight">SMK JAYA</p>
                            <p class="text-gray-100 text-[11px] leading-tight">Penerimaan Siswa Baru</p>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('logout') }}" class="hidden md:block">
                        @csrf
                        <button
                            class="bg-white/10 hover:bg-white/20 px-3 py-1.5 rounded-full text-xs font-semibold transition">
                            {{ auth()->user()->name }} &middot; Keluar
                        </button>
                    </form>
                </div>

                <nav class="flex flex-wrap gap-1 pb-2 -mt-1">
                    @if (auth()->user()->role === 'calon_siswa')
                        <a href="{{ route('siswa.dashboard') }}"
                            class="px-4 py-2 rounded-full text-xs font-semibold transition {{ request()->routeIs('siswa.dashboard') ? 'bg-white text-gray-800' : 'text-gray-100 hover:bg-white/10' }}">
                            Dashboard
                        </a>
                    @else
                        <a href="{{ route('admin.dashboard') }}"
                            class="px-4 py-2 rounded-full text-xs font-semibold transition {{ request()->routeIs('admin.dashboard') ? 'bg-white text-gray-800' : 'text-gray-100 hover:bg-white/10' }}">
                            Dashboard
                        </a>
                        <a href="{{ route('admin.pendaftaran.index') }}"
                            class="px-4 py-2 rounded-full text-xs font-semibold transition {{ request()->routeIs('admin.pendaftaran.*') ? 'bg-white text-gray-800' : 'text-gray-100 hover:bg-white/10' }}">
                            Data Pendaftar
                        </a>
                        <a href="{{ route('admin.jurusan.index') }}"
                            class="px-4 py-2 rounded-full text-xs font-semibold transition {{ request()->routeIs('admin.jurusan.*') ? 'bg-white text-gray-800' : 'text-gray-100 hover:bg-white/10' }}">
                            Jurusan
                        </a>
                        <a href="{{ route('admin.laporan') }}"
                            class="px-4 py-2 rounded-full text-xs font-semibold transition {{ request()->routeIs('admin.laporan') ? 'bg-white text-gray-800' : 'text-gray-100 hover:bg-white/10' }}">
                            Laporan
                        </a>
                    @endif
                </nav>
            </div>

            <div class="md:hidden border-t border-white/10 px-4 py-2 flex items-center justify-between">
                <span class="text-gray-100 text-xs">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button class="text-xs underline">Keluar</button>
                </form>
            </div>
        </header>

        <div class="max-w-6xl mx-auto px-4 md:px-6 py-6">
            <div class="flex items-center justify-between mb-5">
                <h2 class="text-lg font-bold text-slate-800">@yield('title', 'Dashboard')</h2>
                <span
                    class="text-[11px] font-semibold uppercase tracking-wide bg-gray-100 text-gray-700 px-3 py-1 rounded-full">
                    {{ ucfirst(str_replace('_', ' ', auth()->user()->role)) }}
                </span>
            </div>

            @if (session('status'))
                <div class="mb-5 border border-emerald-300 bg-emerald-50 text-emerald-800 px-4 py-2.5 rounded-lg shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 border border-red-300 bg-red-50 text-red-800 px-4 py-2.5 rounded-lg shadow-sm">
                    <p class="font-semibold mb-1">Periksa kembali isian:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </div>

        <footer class="max-w-6xl mx-auto px-4 md:px-6 py-4 text-[11px] text-slate-400">
            SMK Jaya &mdash; Sistem Penerimaan Siswa Baru &copy; {{ date('Y') }}
        </footer>
    @else
        <header class="bg-gradient-to-r from-gray-700 to-cyan-700 text-white shadow-md">
            <div class="max-w-5xl mx-auto px-4 h-16 flex items-center justify-between">
                <a href="{{ route('home') }}" class="font-bold tracking-wide flex items-center gap-2">
                    SMK JAYA &mdash; PSB
                </a>
                <div class="space-x-2">
                    <a href="{{ route('login') }}"
                        class="px-4 py-2 rounded-full text-sm hover:bg-white/10 transition">Masuk</a>
                    <a href="{{ route('register') }}"
                        class="px-4 py-2 rounded-full text-sm font-semibold bg-white text-gray-800 hover:bg-gray-50 transition">Daftar</a>
                </div>
            </div>
        </header>

        <main class="max-w-5xl mx-auto px-4 py-8">
            @if (session('status'))
                <div class="mb-5 border border-emerald-300 bg-emerald-50 text-emerald-800 px-4 py-2.5 rounded-lg shadow-sm">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-5 border border-red-300 bg-red-50 text-red-800 px-4 py-2.5 rounded-lg shadow-sm">
                    <p class="font-semibold mb-1">Periksa kembali isian:</p>
                    <ul class="list-disc list-inside space-y-0.5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="border-t text-center text-[11px] text-slate-400 py-4 mt-4">
            SMK Jaya &mdash; Sistem Penerimaan Siswa Baru &copy; {{ date('Y') }}
        </footer>
    @endauth

</body>

</html>
