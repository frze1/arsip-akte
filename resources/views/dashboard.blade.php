@extends('layouts.app')

@section('title', 'Dashboard Statistik Arsip - Meja III PA Sumber')

@section('content')
<div class="flex flex-col w-full">

    <!-- Top Visual Accent & Hero Banner (Matching Stitch Dashboard) -->
    <div class="w-full px-4 sm:px-6 lg:px-8 pt-4 pb-8 bg-gradient-to-b from-surface-container to-surface">
        
        <!-- Welcome Header Panel -->
        <div class="flex flex-col xl:flex-row xl:items-end justify-between gap-4 pb-4">
            <div class="flex flex-col gap-1 max-w-3xl">
                <div class="flex flex-wrap items-center gap-2 mb-1">
                    <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-secondary text-on-secondary text-xs font-bold tracking-wide shadow-xs">
                        <span class="w-2 h-2 rounded-full bg-surface-bright animate-pulse"></span>
                        Loket Aktif Meja III
                    </span>
                    <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full bg-surface-container-high text-on-surface-variant text-xs font-medium">
                        <span class="material-symbols-outlined text-[15px]">schedule</span>
                        {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }} &bull; Jam Pelayanan 08.00 - 15.00 WIB
                    </span>
                </div>
                <h1 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
                    Selamat Datang, {{ Auth::user()->name ?? 'Petugas Loket' }}
                </h1>
                <p class="text-xs sm:text-sm text-on-surface-variant">
                    Sistem Informasi Pelacakan &amp; Verifikasi Pengambilan Akta Cerai &bull; Pengadilan Agama Sumber Kelas IA
                </p>
            </div>

            <!-- Quick Action Buttons -->
            <div class="flex flex-wrap items-center gap-2">
                <a href="{{ route('arsip.index') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-primary-container hover:bg-secondary text-on-surface hover:text-on-secondary transition-all shadow-sm font-bold text-xs group">
                    <span class="material-symbols-outlined text-[19px] text-secondary group-hover:text-on-secondary transition-colors">manage_search</span>
                    <span>Pencarian Cepat Arsip</span>
                </a>
                <a href="{{ route('pengambilan.verifikasi') }}" class="inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-secondary hover:bg-secondary/90 text-on-secondary transition-all shadow-sm font-bold text-xs">
                    <span class="material-symbols-outlined text-[19px]">assignment_turned_in</span>
                    <span>Mulai Verifikasi Baru</span>
                </a>
            </div>
        </div>

        <!-- Live Search Bar -->
        <div class="mt-2 p-3 sm:p-4 rounded-2xl bg-surface-container-low shadow-sm border border-outline-variant/30">
            <form method="GET" action="{{ route('arsip.index') }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-3">
                <div class="relative flex-1">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-on-surface-variant text-[20px]">search</span>
                    <input type="text" name="q" placeholder="Ketik Nomor Perkara (cth: 1425/Pdt.G/2024/PA.Sbr) atau NIK / Nama Pemilik Akta..."
                        class="w-full pl-11 pr-4 py-3 rounded-xl bg-primary-container text-on-surface placeholder:text-on-surface-variant/60 text-xs sm:text-sm font-medium focus:outline-none focus:ring-2 focus:ring-secondary/50 shadow-inner">
                </div>
                <button type="submit" class="inline-flex items-center justify-center gap-1.5 px-5 py-3 rounded-xl bg-secondary hover:bg-secondary/90 text-on-secondary font-bold text-xs shadow-sm transition">
                    <span class="material-symbols-outlined text-[18px]">search</span>
                    <span>Telusuri Arsip</span>
                </button>
            </form>
        </div>
    </div>

    <!-- Main Content Layout (Stats + Interactive Mosaic) -->
    <div class="w-full px-4 sm:px-6 lg:px-8 py-6 flex flex-col gap-6">

        <!-- 3 Summary Statistical Cards (Matching Stitch UI) -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 sm:gap-6">
            <!-- Card 1: Total Arsip Terdata -->
            <div class="p-5 rounded-2xl bg-surface-container-low shadow-sm border border-outline-variant/30 relative overflow-hidden flex flex-col justify-between">
                <div class="flex items-start justify-between gap-2 mb-4">
                    <div class="flex flex-col">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Register Buku Fisik</span>
                        <h3 class="text-sm font-bold text-on-surface mt-0.5">Total Arsip Terdata</h3>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-secondary text-on-secondary flex items-center justify-center shadow-xs shrink-0">
                        <span class="material-symbols-outlined text-[24px]">folder_special</span>
                    </div>
                </div>
                <div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-on-surface">{{ number_format($stats['total']) }}</span>
                        <span class="text-xs text-on-surface-variant font-semibold">Berkas Fisik</span>
                    </div>
                    <p class="mt-2 text-[11px] text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-secondary text-[16px]">verified</span>
                        <span>Tercatat resmi dalam Buku Induk Akta Cerai PA Sumber</span>
                    </p>
                </div>
            </div>

            <!-- Card 2: Belum Diambil (Tersedia) -->
            <div class="p-5 rounded-2xl bg-surface-container-low shadow-sm border border-outline-variant/30 relative overflow-hidden flex flex-col justify-between">
                <div class="flex items-start justify-between gap-2 mb-4">
                    <div class="flex flex-col">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-secondary">Penyimpanan Aktif Meja III</span>
                        <h3 class="text-sm font-bold text-on-surface mt-0.5">Belum Diambil (Tersedia)</h3>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-primary-container text-secondary flex items-center justify-center shadow-xs shrink-0">
                        <span class="material-symbols-outlined text-[24px]">shelves</span>
                    </div>
                </div>
                <div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-secondary">{{ number_format($stats['tersedia']) }}</span>
                        <span class="text-xs text-on-surface-variant font-semibold">Berkas Siap</span>
                    </div>
                    <div class="mt-2 flex items-center gap-1.5">
                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-primary-container text-on-surface text-[11px] font-bold">
                            <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                            Tersedia di Lemari Arsip &amp; Rak Boks
                        </span>
                    </div>
                </div>
            </div>

            <!-- Card 3: Arsip Sudah Diambil -->
            <div class="p-5 rounded-2xl bg-surface-container-low shadow-sm border border-outline-variant/30 relative overflow-hidden flex flex-col justify-between">
                <div class="flex items-start justify-between gap-2 mb-4">
                    <div class="flex flex-col">
                        <span class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Validasi Serah Terima</span>
                        <h3 class="text-sm font-bold text-on-surface mt-0.5">Arsip Sudah Diambil</h3>
                    </div>
                    <div class="w-11 h-11 rounded-xl bg-surface-container-highest text-on-surface flex items-center justify-center shadow-xs shrink-0">
                        <span class="material-symbols-outlined text-[24px]">how_to_reg</span>
                    </div>
                </div>
                <div>
                    <div class="flex items-baseline gap-2">
                        <span class="text-3xl font-extrabold text-on-surface">{{ number_format($stats['sudah_diambil']) }}</span>
                        <span class="text-xs text-on-surface-variant font-semibold">Telah Diserahkan</span>
                    </div>
                    <p class="mt-2 text-[11px] text-on-surface-variant flex items-center gap-1">
                        <span class="material-symbols-outlined text-secondary text-[16px]">check_circle</span>
                        <span>Berita acara fisik &amp; dokumentasi foto lengkap</span>
                    </p>
                </div>
            </div>
        </div>

        <!-- Visual Infographic & Operational Status Mosaic (Stitch UI) -->
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
            
            <!-- Operational Progress & Hourly Graphic -->
            <div class="lg:col-span-8 p-5 rounded-2xl bg-surface-container-low shadow-sm border border-outline-variant/30 flex flex-col justify-between">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2 pb-3 border-b border-surface-container">
                    <div>
                        <span class="text-[10px] font-bold uppercase tracking-wider text-on-surface-variant">Performa Pelayanan Hari Ini</span>
                        <h3 class="text-base font-bold text-on-surface">Statistik Serah Terima Harian Meja III</h3>
                    </div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 rounded-lg bg-primary-container text-on-surface text-xs font-semibold">
                        <span class="material-symbols-outlined text-secondary text-[17px]">event_note</span>
                        <span>Total Diambil Hari Ini: <strong>{{ number_format($stats['hari_ini']) }} Berkas</strong></span>
                    </div>
                </div>

                <!-- Custom Inline Vector Data Graph -->
                <div class="my-4 p-4 rounded-xl bg-surface-container">
                    <div class="flex items-center justify-between text-on-surface-variant text-xs mb-2">
                        <span>Rincian Waktu Pelayanan Pengambilan</span>
                        <span class="font-bold text-secondary">Pelayanan Hari Kerja Aktif</span>
                    </div>
                    
                    <svg class="w-full h-20 overflow-visible" preserveAspectRatio="none" viewBox="0 0 600 70">
                        <line x1="0" y1="65" x2="600" y2="65" stroke="#cfc5bc" stroke-width="1.5" stroke-dasharray="4"></line>
                        <line x1="0" y1="35" x2="600" y2="35" stroke="#cfc5bc" stroke-width="1" stroke-dasharray="4" opacity="0.4"></line>
                        <!-- Dynamic Curve Line -->
                        <path d="M 0,60 Q 100,50 200,25 T 400,18 T 600,45" fill="none" stroke="#934938" stroke-width="3" stroke-linecap="round"></path>
                        <!-- Circles on nodes -->
                        <circle cx="200" cy="25" r="5" fill="#f8ede3" stroke="#934938" stroke-width="2.5"></circle>
                        <circle cx="400" cy="18" r="6" fill="#934938" stroke="#f8ede3" stroke-width="2"></circle>
                        <circle cx="550" cy="40" r="5" fill="#f8ede3" stroke="#934938" stroke-width="2.5"></circle>
                    </svg>

                    <div class="grid grid-cols-4 pt-2 text-center text-on-surface-variant text-[11px] font-medium">
                        <div>08.00 - 09.30</div>
                        <div>09.30 - 11.30 (Puncak)</div>
                        <div>11.30 - 13.30</div>
                        <div>13.30 - 15.00</div>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                    <div class="p-3 rounded-xl bg-surface-container flex flex-col">
                        <span class="text-[10px] text-on-surface-variant uppercase font-semibold">Tingkat Ketepatan Identitas</span>
                        <span class="text-lg font-extrabold text-on-surface mt-0.5">100%</span>
                        <span class="text-[10px] text-on-surface-variant">Sesuai KTP-el asli</span>
                    </div>
                    <div class="p-3 rounded-xl bg-surface-container flex flex-col">
                        <span class="text-[10px] text-on-surface-variant uppercase font-semibold">Waktu Rata-rata Loket</span>
                        <span class="text-lg font-extrabold text-on-surface mt-0.5">3.4 Menit</span>
                        <span class="text-[10px] text-on-surface-variant">Per serah terima fisik</span>
                    </div>
                    <div class="p-3 rounded-xl bg-surface-container flex flex-col">
                        <span class="text-[10px] text-on-surface-variant uppercase font-semibold">Status Berkas Siap</span>
                        <span class="text-lg font-extrabold text-secondary mt-0.5">{{ number_format($stats['tersedia']) }} Berkas</span>
                        <span class="text-[10px] text-on-surface-variant">Ruang simpan Meja III</span>
                    </div>
                </div>
            </div>

            <!-- Protocol & Court Archival Guidance Card -->
            <div class="lg:col-span-4 p-5 rounded-2xl bg-surface-container-low shadow-sm border border-outline-variant/30 flex flex-col justify-between">
                <div>
                    <div class="flex items-center gap-2 mb-3">
                        <div class="w-8 h-8 rounded-lg bg-secondary text-on-secondary flex items-center justify-center">
                            <span class="material-symbols-outlined text-[18px]">verified_user</span>
                        </div>
                        <h4 class="text-xs font-bold text-on-surface uppercase tracking-wide">Protokol Penyerahan Akta Cerai</h4>
                    </div>

                    <div class="flex flex-col gap-2.5 text-xs text-on-surface-variant mt-3">
                        <div class="flex items-start gap-2 bg-surface-container p-2.5 rounded-xl">
                            <span class="material-symbols-outlined text-secondary text-[18px] shrink-0 mt-0.5">check_circle</span>
                            <p class="text-[11px] leading-relaxed">Wajib menunjukkan identitas KTP-el asli pihak bersangkutan.</p>
                        </div>
                        <div class="flex items-start gap-2 bg-surface-container p-2.5 rounded-xl">
                            <span class="material-symbols-outlined text-secondary text-[18px] shrink-0 mt-0.5">check_circle</span>
                            <p class="text-[11px] leading-relaxed">Surat kuasa bermeterai asli jika diwakilkan keluarga lurus.</p>
                        </div>
                        <div class="flex items-start gap-2 bg-surface-container p-2.5 rounded-xl">
                            <span class="material-symbols-outlined text-secondary text-[18px] shrink-0 mt-0.5">check_circle</span>
                            <p class="text-[11px] leading-relaxed">Dokumentasi foto wajah pengambil &amp; tanda tangan berita acara.</p>
                        </div>
                    </div>
                </div>

                <div class="mt-4 p-3 rounded-xl bg-primary-container text-on-surface flex items-center justify-between border border-secondary/20">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-secondary text-[20px]">menu_book</span>
                        <span class="text-xs font-bold">Buku Register Meja III</span>
                    </div>
                    <span class="text-[10px] bg-surface-container px-2 py-0.5 rounded-full font-bold text-secondary">Tahun {{ date('Y') }}</span>
                </div>
            </div>

        </div>

        <!-- Recent Activity Section: Riwayat Pengambilan Terbaru (Matching Stitch UI) -->
        <div class="flex flex-col gap-3">
            <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-2 pb-1">
                <div>
                    <div class="flex items-center gap-2">
                        <span class="w-2.5 h-5 rounded-full bg-secondary"></span>
                        <h2 class="text-base sm:text-lg font-bold text-on-surface">Riwayat Pengambilan Terbaru</h2>
                    </div>
                    <p class="text-xs text-on-surface-variant mt-0.5">
                        Daftar penyerahan fisik akta cerai yang baru saja selesai diverifikasi di loket Meja III
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <span class="text-[11px] text-on-surface-variant">Menampilkan 5 Data Terkini</span>
                </div>
            </div>

            <div class="w-full rounded-2xl bg-surface-container-low shadow-sm border border-outline-variant/30 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-xs">
                        <thead>
                            <tr class="bg-surface-container text-on-surface-variant font-bold text-[11px] uppercase tracking-wider">
                                <th class="py-3 px-4 text-center w-12">No</th>
                                <th class="py-3 px-4">Waktu Penyerahan</th>
                                <th class="py-3 px-4">Nama Penerima</th>
                                <th class="py-3 px-4">Nomor Perkara</th>
                                <th class="py-3 px-4">No. Seri Akta Fisik</th>
                                <th class="py-3 px-4">Petugas Loket</th>
                                <th class="py-3 px-4 text-center">Status</th>
                                <th class="py-3 px-4 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-surface-container">
                            @forelse ($recentHandover as $index => $item)
                                <tr class="hover:bg-primary-container/40 transition-colors">
                                    <td class="py-3.5 px-4 text-center text-on-surface-variant font-bold">
                                        {{ sprintf('%02d', $index + 1) }}
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex flex-col">
                                            <span class="font-bold text-on-surface">{{ $item->tanggal_pengambilan->format('H:i') }} WIB</span>
                                            <span class="text-[11px] text-on-surface-variant">{{ $item->tanggal_pengambilan->translatedFormat('d M Y') }}</span>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4">
                                        <div class="flex items-center gap-2.5">
                                            <div class="w-8 h-8 rounded-full bg-secondary text-on-secondary flex items-center justify-center font-bold text-xs shrink-0">
                                                {{ substr($item->nama_pengambil, 0, 1) }}
                                            </div>
                                            <div class="flex flex-col min-w-0">
                                                <span class="font-bold text-on-surface truncate">{{ $item->nama_pengambil }}</span>
                                                <span class="text-[10px] font-mono text-on-surface-variant">NIK: {{ $item->nik_pengambil }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="py-3.5 px-4 font-mono font-semibold text-secondary">
                                        {{ $item->arsip?->nomor_perkara ?? '-' }}
                                    </td>
                                    <td class="py-3.5 px-4 font-mono font-bold text-on-surface">
                                        {{ $item->arsip?->nomor_akta_cerai ?? '-' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-on-surface">
                                        {{ $item->petugas?->name ?? 'Petugas Loket' }}
                                    </td>
                                    <td class="py-3.5 px-4 text-center">
                                        <span class="inline-flex items-center gap-1 px-2.5 py-0.5 rounded-full bg-primary-container text-on-surface text-[10px] font-bold shadow-xs">
                                            <span class="w-1.5 h-1.5 rounded-full bg-secondary"></span>
                                            Selesai Diserahkan
                                        </span>
                                    </td>
                                    <td class="py-3.5 px-4 text-right">
                                        <a href="{{ route('pengambilan.tanda-terima', $item->arsip_akte_id) }}" target="_blank"
                                            class="inline-flex items-center gap-1 px-3 py-1.5 rounded-lg bg-primary-container hover:bg-secondary text-on-surface hover:text-on-secondary transition font-bold text-xs shadow-xs">
                                            <span class="material-symbols-outlined text-[15px]">receipt_long</span>
                                            <span>Tanda Terima</span>
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="py-8 text-center text-on-surface-variant text-xs">
                                        Belum ada riwayat penyerahan akta cerai yang tercatat hari ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

    </div>

</div>
@endsection
