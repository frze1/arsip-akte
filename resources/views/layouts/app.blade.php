<!DOCTYPE html>
<html lang="id" class="h-full bg-slate-50">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Sistem Pelacakan Akte Cerai') - Pengadilan Agama Sumber</title>
    
    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
        [x-cloak] { display: none !important; }
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="h-full flex flex-col text-slate-800 antialiased selection:bg-emerald-600 selection:text-white">

    <!-- Top Navigation Bar -->
    <header class="bg-gradient-to-r from-emerald-900 via-emerald-800 to-teal-900 text-white shadow-lg sticky top-0 z-40 no-print border-b border-emerald-700/50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-18">
                <!-- Branding PA Sumber -->
                <a href="{{ route('arsip.index') }}" class="flex items-center gap-3.5 group">
                    <div class="w-11 h-11 rounded-xl bg-white/10 backdrop-blur border border-white/20 flex items-center justify-center text-amber-300 shadow-inner group-hover:scale-105 transition-transform">
                        <!-- Scales of Justice Emblem Icon -->
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                        </svg>
                    </div>
                    <div>
                        <div class="flex items-center gap-2">
                            <span class="text-base sm:text-lg font-bold tracking-tight text-white">SIP-Akte</span>
                            <span class="text-[10px] font-semibold bg-emerald-500/30 text-emerald-200 border border-emerald-400/30 px-2 py-0.5 rounded-full uppercase tracking-wider">Loket Arsip</span>
                        </div>
                        <p class="text-xs text-emerald-200/80 font-medium hidden sm:block">Pengadilan Agama Sumber Kelas 1A</p>
                    </div>
                </a>

                <!-- Right Action & Petugas Profile -->
                <div class="flex items-center gap-3 sm:gap-4">
                    <a href="{{ route('arsip.index') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg text-xs font-semibold text-emerald-100 hover:text-white hover:bg-white/10 transition">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                        <span>Daftar Arsip</span>
                    </a>

                    <div class="h-6 w-px bg-white/20 hidden sm:block"></div>

                    <!-- Petugas User Info -->
                    <div class="flex items-center gap-2.5">
                        <div class="w-8 h-8 rounded-full bg-emerald-600 border border-emerald-400/40 flex items-center justify-center text-xs font-bold text-white shadow-sm">
                            {{ substr(Auth::user()->name ?? 'P', 0, 1) }}
                        </div>
                        <div class="text-left hidden md:block">
                            <p class="text-xs font-semibold text-white leading-tight truncate max-w-[160px]">{{ Auth::user()->name ?? 'Petugas Loket' }}</p>
                            <span class="text-[10px] text-emerald-300">Petugas Terautentikasi</span>
                        </div>

                        <!-- Logout Button -->
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" title="Keluar dari Sistem" class="p-2 text-emerald-200 hover:text-white hover:bg-red-500/20 rounded-lg transition" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                                <svg class="w-5 h-5 text-red-200 hover:text-red-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                                </svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </header>

    <!-- Main Container -->
    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
        <!-- Toast Alerts -->
        @if (session('success'))
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-5 bg-emerald-50 border border-emerald-300 text-emerald-900 rounded-xl p-4 flex items-start justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="p-1.5 bg-emerald-500 text-white rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-emerald-900">Operasi Berhasil</h4>
                        <p class="text-xs text-emerald-700 mt-0.5">{{ session('success') }}</p>
                    </div>
                </div>
                <button @click="show = false" class="text-emerald-500 hover:text-emerald-700">&times;</button>
            </div>
        @endif

        @if (session('error'))
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-5 bg-rose-50 border border-rose-300 text-rose-900 rounded-xl p-4 flex items-start justify-between shadow-sm">
                <div class="flex items-center gap-3">
                    <div class="p-1.5 bg-rose-500 text-white rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-rose-900">Perhatian / Gagal</h4>
                        <p class="text-xs text-rose-700 mt-0.5">{{ session('error') }}</p>
                    </div>
                </div>
                <button @click="show = false" class="text-rose-500 hover:text-rose-700">&times;</button>
            </div>
        @endif

        @if ($errors->any())
            <div x-data="{ show: true }" x-show="show" x-transition class="mb-5 bg-amber-50 border border-amber-300 text-amber-900 rounded-xl p-4 flex items-start justify-between shadow-sm">
                <div class="flex items-start gap-3">
                    <div class="p-1.5 bg-amber-500 text-white rounded-lg mt-0.5">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path></svg>
                    </div>
                    <div>
                        <h4 class="text-sm font-bold text-amber-900">Periksa Kembali Isian Formulir</h4>
                        <ul class="text-xs text-amber-800 list-disc list-inside mt-1 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <button @click="show = false" class="text-amber-500 hover:text-amber-700">&times;</button>
            </div>
        @endif

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="bg-white border-t border-slate-200 py-4 no-print text-center text-xs text-slate-500">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                <span>Sistem Informasi Pelacakan & Verifikasi Akte Cerai &bull; PA Sumber Kelas 1A</span>
            </div>
            <p>&copy; {{ date('Y') }} Pengadilan Agama Sumber. Seluruh Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
