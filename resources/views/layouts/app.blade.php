<!DOCTYPE html>
<html lang="id" class="h-full bg-surface">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIP-AKTA PA SUMBER') - Pengadilan Agama Sumber Kelas IA</title>
    
    <!-- Google Fonts: Plus Jakarta Sans & Material Symbols Outlined -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Material+Symbols+Outlined:opsz,wght,FILL,GRAD@20..48,100..700,0..1,-50..200" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background-color: #fff8f3;
            color: #201b11;
        }
        [x-cloak] { display: none !important; }
        .material-symbols-outlined {
            font-variation-settings: 'FILL' 0, 'wght' 400, 'GRAD' 0, 'opsz' 24;
        }
        .material-symbols-outlined.fill {
            font-variation-settings: 'FILL' 1;
        }
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; }
        }
    </style>
</head>
<body class="bg-surface font-sans text-on-surface antialiased min-h-screen flex flex-col">

    <!-- Top Navigation Header (Matching Stitch Design) -->
    <header class="fixed top-0 w-full z-50 bg-secondary shadow-[0_1px_8px_rgba(0,0,0,0.08)] no-print">
        <div class="h-16 w-full px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            
            <!-- Branding -->
            <div class="flex items-center gap-6">
                <a href="{{ route('arsip.index') }}" class="flex items-center gap-3 group">
                    <div class="w-10 h-10 rounded-lg bg-primary-container flex items-center justify-center text-secondary shadow-sm group-hover:scale-105 transition-transform">
                        <span class="material-symbols-outlined text-[24px]">gavel</span>
                    </div>
                    <div class="flex flex-col">
                        <span class="text-sm font-bold tracking-wide text-on-secondary">SIP-AKTA PA SUMBER</span>
                        <span class="text-[11px] text-secondary-fixed opacity-90 hidden sm:block">Pengadilan Agama Sumber Kelas IA</span>
                    </div>
                </a>

                <!-- 4 Navigation Links Sesuai stitch_arsip_akte_cerai_ui -->
                <nav class="hidden xl:flex items-center gap-1.5" data-active-classes="bg-primary-container text-on-surface font-bold rounded-lg px-3.5 py-2 shadow-xs">
                    <a href="{{ route('dashboard') }}" class="px-3.5 py-2 rounded-lg text-xs font-bold transition-colors {{ request()->routeIs('dashboard') ? 'bg-primary-container text-on-surface shadow-xs' : 'text-on-secondary hover:bg-secondary-container/20' }}">
                        Dashboard
                    </a>
                    <a href="{{ route('arsip.index') }}" class="px-3.5 py-2 rounded-lg text-xs font-bold transition-colors {{ request()->routeIs('arsip.index') ? 'bg-primary-container text-on-surface shadow-xs' : 'text-on-secondary hover:bg-secondary-container/20' }}">
                        Pencarian &amp; Arsip
                    </a>
                    <a href="{{ route('arsip.detail-berkas') }}" class="px-3.5 py-2 rounded-lg text-xs font-bold transition-colors {{ request()->routeIs('arsip.detail-berkas*') || request()->routeIs('arsip.show') ? 'bg-primary-container text-on-surface shadow-xs' : 'text-on-secondary hover:bg-secondary-container/20' }}">
                        Detail Berkas
                    </a>
                    <a href="{{ route('pengambilan.verifikasi') }}" class="px-3.5 py-2 rounded-lg text-xs font-bold transition-colors {{ request()->routeIs('pengambilan.verifikasi*') ? 'bg-primary-container text-on-surface shadow-xs' : 'text-on-secondary hover:bg-secondary-container/20' }}">
                        Verifikasi Pengambilan
                    </a>
                </nav>
            </div>

            <!-- Petugas Info & Actions -->
            <div class="flex items-center gap-3">
                <div class="hidden sm:flex flex-col text-right">
                    <span class="text-xs font-bold text-on-secondary">{{ Auth::user()->name ?? 'Petugas Loket' }}</span>
                    <span class="text-[10px] text-secondary-fixed opacity-90">Meja III / Loket Pengambilan</span>
                </div>

                <div class="w-8 h-8 rounded-full bg-primary flex items-center justify-center text-on-primary text-xs font-bold shadow-xs">
                    <span class="material-symbols-outlined text-[18px]">person</span>
                </div>

                <!-- Logout Button -->
                <form action="{{ route('logout') }}" method="POST" class="inline">
                    @csrf
                    <button type="submit" title="Keluar dari Sistem" class="w-9 h-9 rounded-lg bg-secondary-container/20 hover:bg-rose-600 text-on-secondary flex items-center justify-center transition-colors cursor-pointer" onclick="return confirm('Apakah Anda yakin ingin keluar?')">
                        <span class="material-symbols-outlined text-[19px]">logout</span>
                    </button>
                </form>
            </div>
        </div>
    </header>

    <!-- Main Content Container with padding-top for fixed header -->
    <main class="w-full pt-16 flex-1 flex flex-col">
        <!-- Toast Alerts -->
        <div class="max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 pt-4">
            @if (session('success'))
                <div x-data="{ show: true }" x-show="show" x-transition class="mb-4 bg-primary-container border border-secondary/30 text-on-surface rounded-xl p-4 flex items-start justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]">check_circle</span>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-secondary">Operasi Berhasil</h4>
                            <p class="text-xs text-on-surface-variant mt-0.5">{{ session('success') }}</p>
                        </div>
                    </div>
                    <button @click="show = false" class="text-outline hover:text-on-surface text-lg cursor-pointer">&times;</button>
                </div>
            @endif

            @if (session('error'))
                <div x-data="{ show: true }" x-show="show" x-transition class="mb-4 bg-error-container border border-error/30 text-on-error-container rounded-xl p-4 flex items-start justify-between shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-lg bg-error text-on-error flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[20px]">error</span>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-error">Perhatian / Gagal</h4>
                            <p class="text-xs text-on-error-container mt-0.5">{{ session('error') }}</p>
                        </div>
                    </div>
                    <button @click="show = false" class="text-error hover:text-on-error-container text-lg cursor-pointer">&times;</button>
                </div>
            @endif

            @if ($errors->any())
                <div x-data="{ show: true }" x-show="show" x-transition class="mb-4 bg-error-container border border-error/30 text-on-error-container rounded-xl p-4 flex items-start justify-between shadow-sm">
                    <div class="flex items-start gap-3">
                        <div class="w-8 h-8 rounded-lg bg-error text-on-error flex items-center justify-center shrink-0 mt-0.5">
                            <span class="material-symbols-outlined text-[20px]">warning</span>
                        </div>
                        <div>
                            <h4 class="text-xs font-bold uppercase tracking-wider text-error">Periksa Kembali Isian Formulir</h4>
                            <ul class="text-xs text-on-error-container list-disc list-inside mt-1 space-y-0.5">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                    <button @click="show = false" class="text-error hover:text-on-error-container text-lg cursor-pointer">&times;</button>
                </div>
            @endif
        </div>

        @yield('content')
    </main>

    <!-- Footer -->
    <footer class="w-full bg-surface-container py-4 no-print text-center text-xs text-on-surface-variant border-t border-outline-variant/30 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex flex-col sm:flex-row items-center justify-between gap-2">
            <div class="flex items-center gap-2">
                <span class="inline-block w-2 h-2 rounded-full bg-secondary animate-pulse"></span>
                <span>SIP-AKTA Meja III &bull; Pengadilan Agama Sumber Kelas IA</span>
            </div>
            <p>&copy; {{ date('Y') }} Pengadilan Agama Sumber. Seluruh Hak Cipta Dilindungi.</p>
        </div>
    </footer>

    <!-- Mobile Bottom Navigation Bar (4 Menus) -->
    <div class="xl:hidden bg-secondary border-t border-secondary-container/20 px-4 py-2 flex items-center justify-around text-[10px] font-bold text-on-secondary fixed bottom-0 left-0 right-0 z-40 no-print shadow-lg">
        <a href="{{ route('dashboard') }}" class="flex flex-col items-center gap-0.5 {{ request()->routeIs('dashboard') ? 'text-secondary-fixed font-black' : 'opacity-80' }}">
            <span class="material-symbols-outlined text-[20px]">dashboard</span>
            <span>Dashboard</span>
        </a>
        <a href="{{ route('arsip.index') }}" class="flex flex-col items-center gap-0.5 {{ request()->routeIs('arsip.index') ? 'text-secondary-fixed font-black' : 'opacity-80' }}">
            <span class="material-symbols-outlined text-[20px]">search</span>
            <span>Pencarian</span>
        </a>
        <a href="{{ route('arsip.detail-berkas') }}" class="flex flex-col items-center gap-0.5 {{ request()->routeIs('arsip.detail-berkas*') || request()->routeIs('arsip.show') ? 'text-secondary-fixed font-black' : 'opacity-80' }}">
            <span class="material-symbols-outlined text-[20px]">description</span>
            <span>Detail</span>
        </a>
        <a href="{{ route('pengambilan.verifikasi') }}" class="flex flex-col items-center gap-0.5 {{ request()->routeIs('pengambilan.verifikasi*') ? 'text-secondary-fixed font-black' : 'opacity-80' }}">
            <span class="material-symbols-outlined text-[20px]">verified</span>
            <span>Verifikasi</span>
        </a>
    </div>

    @stack('scripts')
</body>
</html>
