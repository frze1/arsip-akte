@extends('layouts.app')

@section('title', 'Detail Arsip Akta Cerai - ' . $arsip->nomor_akta_cerai)

@push('styles')
<style>
    body.arsip-theme {
        --color-primary: #00843d;
        --color-primary-container: #ffffff;
        --color-on-primary: #ffffff;
        --color-on-primary-container: #145b35;
        --color-inverse-primary: #a6ddb9;
        --color-secondary: #00843d;
        --color-secondary-container: #38a567;
        --color-on-secondary: #ffffff;
        --color-on-secondary-container: #064524;
        --color-secondary-fixed: #d8f4e1;
        --color-secondary-fixed-dim: #b6e7c7;
        --color-on-secondary-fixed: #063a1f;
        --color-on-secondary-fixed-variant: #17663a;
        --color-surface: #f3f4f3;
        --color-surface-dim: #e2e8e4;
        --color-surface-bright: #ffffff;
        --color-surface-variant: #edf1ee;
        --color-surface-container-lowest: #ffffff;
        --color-surface-container-low: #ffffff;
        --color-surface-container: #f3f5f4;
        --color-surface-container-high: #edf1ee;
        --color-surface-container-highest: #e7ece9;
        --color-on-surface: #1f2d3d;
        --color-on-surface-variant: #65756b;
        --color-outline: #7a8980;
        --color-outline-variant: #dce3de;
        background-color: var(--color-surface);
        color: var(--color-on-surface);
    }

    body.arsip-theme nav.arsip-main-nav .arsip-active-link {
        background: #ffffff;
        color: #00843d;
    }

    @media (min-width: 768px) {
        body.arsip-theme nav.arsip-main-nav {
            display: flex;
            position: absolute;
            left: 50%;
            transform: translateX(-50%);
        }

        body.arsip-theme .arsip-mobile-nav {
            display: none;
        }
    }

    @media (max-width: 767px) {
        body.arsip-theme main {
            padding-bottom: 3.5rem;
        }
    }

    .detail-card {
        background-color: #ffffff;
        border: 1px solid #e2e7e4;
        border-radius: 14px;
        box-shadow: 0 1px 4px rgba(15, 23, 42, 0.03);
        overflow: hidden;
    }

    .detail-card-header {
        background-color: #ffffff;
        padding: 16px 24px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 12px;
        border-bottom: 1px solid #edf0ee;
    }

    .detail-card-tag {
        display: inline-flex;
        align-items: center;
        padding: 4px 10px;
        border-radius: 6px;
        background-color: #f3f5f4;
        border: 1px solid #e4e9e6;
        color: #65756b;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.04em;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .detail-soft-box {
        background-color: #f3f5f4;
        border: 1px solid #e4e9e6;
        border-radius: 10px;
    }

    .detail-icon-soft {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background-color: #eff8f2;
        border: 1px solid #d4ebdc;
        color: var(--color-secondary);
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .detail-icon-solid {
        width: 36px;
        height: 36px;
        border-radius: 9px;
        background-color: var(--color-secondary);
        color: #ffffff;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }
</style>
@endpush

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-6 flex justify-center">
    <div class="w-full max-w-[960px] flex flex-col gap-5">

        <!-- Breadcrumb & Back Link -->
        <div class="flex flex-wrap items-center justify-between gap-2 px-0.5">
            <div class="flex items-center gap-2 text-xs text-[#65756b]">
                <a href="{{ route('arsip.index') }}" class="hover:text-secondary font-medium transition-colors">Data Arsip Akta</a>
                <span class="text-[#99a59e]">&rsaquo;</span>
                <span class="text-[#1f2d3d] font-bold">Detail Informasi</span>
            </div>
            <a href="{{ route('arsip.index') }}" class="text-xs font-bold text-[#34424d] hover:text-secondary inline-flex items-center gap-1.5 transition-colors">
                <span>&larr;</span>
                <span>Kembali ke Daftar</span>
            </a>
        </div>

        @if(isset($allArsip) && $allArsip->isNotEmpty())
            <!-- Quick Dossier Switcher Toolbar (muncul khusus di route detail-berkas) -->
            <div class="px-4 py-3 bg-white rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs border border-[#e2e7e4] shadow-xs">
                <span class="font-bold text-[#1f2d3d] flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-secondary text-[18px]">folder_open</span>
                    Pilih Berkas Perkara untuk Ditampilkan:
                </span>
                <select onchange="window.location.href='/detail-berkas/' + this.value" class="bg-[#f3f5f4] font-semibold text-[#1f2d3d] py-2 px-3 rounded-lg border border-[#dde2df] text-xs focus:outline-none focus:ring-2 focus:ring-secondary/30">
                    @foreach ($allArsip as $item)
                        <option value="{{ $item->id }}" {{ $arsip->id == $item->id ? 'selected' : '' }}>
                            {{ $item->nomor_akta_cerai }} - {{ $item->nomor_perkara }} ({{ $item->nama_suami }} / {{ $item->nama_istri }}) - [{{ $item->status }}]
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <!-- Hero Banner -->
        <div class="relative overflow-hidden rounded-[14px] bg-secondary text-white px-6 py-6 sm:px-8 sm:py-7 shadow-sm">
            <div class="flex flex-col gap-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-white text-secondary text-[10px] font-extrabold uppercase tracking-wider">
                        {{ $arsip->jenis_perkara }}
                    </span>
                    <span class="text-xs text-white/95 inline-flex items-center gap-1.5 font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-white/85"></span>
                        <span>Terverifikasi Resmi PA Sumber</span>
                    </span>
                </div>

                <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
                    <div class="min-w-0">
                        <p class="text-[10.5px] text-white/80 uppercase tracking-widest font-semibold">Pengadilan Agama Sumber Kelas IA</p>
                        <h1 class="text-2xl sm:text-[26px] font-extrabold text-white tracking-tight mt-1 leading-tight">Detail Informasi Arsip Berkas Fisik</h1>
                        <div class="flex flex-wrap items-center gap-2 mt-2">
                            <span class="text-xs text-white/85 font-medium">Nomor Perkara:</span>
                            <span class="text-sm sm:text-[15px] font-bold tracking-wide font-mono text-white">{{ $arsip->nomor_perkara }}</span>
                        </div>
                    </div>

                    <!-- Physical Status Badge -->
                    <div class="bg-white text-[#1f2d3d] px-4 py-2.5 rounded-xl shadow-sm self-start md:self-center shrink-0">
                        <span class="text-[9.5px] text-[#65756b] leading-none uppercase tracking-wider font-semibold block">Status Dokumen</span>
                        <div class="flex items-center gap-2 mt-1.5">
                            <span class="w-2 h-2 rounded-full shrink-0 {{ $arsip->status === 'Tersedia' ? 'bg-secondary animate-pulse' : 'bg-[#1f2d3d]' }}"></span>
                            <span class="text-xs font-bold {{ $arsip->status === 'Tersedia' ? 'text-secondary' : 'text-[#1f2d3d]' }} whitespace-nowrap">
                                {{ $arsip->status === 'Tersedia' ? 'Berkas Fisik Tersedia' : 'Sudah Diserahkan ke Warga' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KARTU 01: Ringkasan Perkara & Penerbitan Akta -->
        <section class="detail-card">
            <div class="detail-card-header">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="detail-icon-soft">
                        <span class="material-symbols-outlined text-[19px]">description</span>
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-[13.5px] font-bold text-[#1f2d3d] leading-snug">Ringkasan Perkara &amp; Penerbitan Akta</h2>
                        <p class="text-[11px] text-[#65756b] mt-0.5">Data register kepaniteraan hukum dan buku register kutipan akta</p>
                    </div>
                </div>
                <span class="detail-card-tag">KARTU 01</span>
            </div>

            <div class="p-5 sm:p-6 flex flex-col gap-4">
                <!-- Highlighted Serial Number -->
                <div class="detail-soft-box px-5 py-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="min-w-0">
                        <span class="text-[10px] text-[#65756b] uppercase tracking-wider font-semibold block">Nomor Seri Akta Cerai Sah</span>
                        <p class="text-lg sm:text-[21px] font-extrabold font-mono text-[#1f2d3d] tracking-tight mt-0.5">{{ $arsip->nomor_akta_cerai }}</p>
                    </div>
                    <div class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-white border border-[#dce3de] rounded-full text-[#1f2d3d] text-[11.5px] font-bold shadow-xs self-start sm:self-center shrink-0">
                        <span class="material-symbols-outlined text-[16px] text-secondary">check_circle</span>
                        <span>Register PA Sumber Sah</span>
                    </div>
                </div>

                <!-- Attributes Row -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3.5">
                    <div class="detail-soft-box px-4 py-3.5">
                        <span class="text-[10px] text-[#65756b] uppercase tracking-wider font-semibold block">Jenis Gugatan</span>
                        <strong class="text-[13px] font-bold text-[#1f2d3d] mt-1 block">{{ $arsip->jenis_perkara }}</strong>
                    </div>
                    <div class="detail-soft-box px-4 py-3.5">
                        <span class="text-[10px] text-[#65756b] uppercase tracking-wider font-semibold block">Tanggal Putusan</span>
                        <strong class="text-[13px] font-bold text-[#1f2d3d] mt-1 block">{{ $arsip->tanggal_putusan ? $arsip->tanggal_putusan->translatedFormat('d F Y') : '-' }}</strong>
                    </div>
                    <div class="detail-soft-box px-4 py-3.5">
                        <span class="text-[10px] text-[#65756b] uppercase tracking-wider font-semibold block">Tanggal Akta Cerai</span>
                        <strong class="text-[13px] font-bold text-[#1f2d3d] mt-1 block">{{ $arsip->tanggal_akta_cerai ? $arsip->tanggal_akta_cerai->translatedFormat('d F Y') : '-' }}</strong>
                    </div>
                </div>
            </div>
        </section>

        <!-- KARTU 02: Pihak Pemilik Akta Cerai -->
        <section class="detail-card">
            <div class="detail-card-header">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="detail-icon-soft">
                        <span class="material-symbols-outlined text-[19px]">group</span>
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-[13.5px] font-bold text-[#1f2d3d] leading-snug">Pihak Pemilik Akta Cerai</h2>
                        <p class="text-[11px] text-[#65756b] mt-0.5">Identitas kependudukan para pihak berperkara</p>
                    </div>
                </div>
                <span class="detail-card-tag">KARTU 02</span>
            </div>

            <div class="p-5 sm:p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
                <!-- Suami -->
                <div class="detail-soft-box p-4 sm:p-5">
                    <span class="text-[10px] text-[#65756b] uppercase tracking-wider font-semibold block">Pihak Suami (Tergugat / Pemohon)</span>
                    <h4 class="text-sm font-bold text-[#1f2d3d] mt-1.5">{{ $arsip->nama_suami }}</h4>
                    <p class="text-xs font-mono text-[#65756b] mt-1">NIK: {{ $arsip->nik_suami ?? 'Tidak tercatat' }}</p>
                </div>

                <!-- Istri -->
                <div class="detail-soft-box p-4 sm:p-5">
                    <span class="text-[10px] text-[#65756b] uppercase tracking-wider font-semibold block">Pihak Istri (Penggugat / Termohon)</span>
                    <h4 class="text-sm font-bold text-[#1f2d3d] mt-1.5">{{ $arsip->nama_istri }}</h4>
                    <p class="text-xs font-mono text-[#65756b] mt-1">NIK: {{ $arsip->nik_istri ?? 'Tidak tercatat' }}</p>
                </div>
            </div>
        </section>

        <!-- KARTU 03: Penunjuk Lokasi Fisik Blanko Akta -->
        <section class="detail-card">
            <div class="detail-card-header">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="detail-icon-solid">
                        <span class="material-symbols-outlined text-[19px]">inventory_2</span>
                    </div>
                    <div class="min-w-0">
                        <h2 class="text-[13.5px] font-bold text-[#1f2d3d] leading-snug">Penunjuk Lokasi Fisik Blanko Akta</h2>
                        <p class="text-[11px] text-[#65756b] mt-0.5">Posisi lemari, rak, dan boks arsip Meja III</p>
                    </div>
                </div>
                <span class="detail-card-tag">KARTU 03</span>
            </div>

            <div class="p-5 sm:p-6">
                <div class="detail-soft-box px-4 py-4 sm:px-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3.5 min-w-0">
                        <div class="w-11 h-11 rounded-xl bg-secondary text-white flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[24px]">inventory_2</span>
                        </div>
                        <div class="min-w-0">
                            <span class="text-[10px] font-semibold text-[#65756b] uppercase tracking-wider block">Lokasi Rak &amp; Boks Fisik</span>
                            <h3 class="text-base sm:text-lg font-extrabold text-[#1f2d3d] font-mono mt-0.5">{{ $arsip->lokasi_lengkap }}</h3>
                        </div>
                    </div>

                    @if($arsip->catatan_fisik)
                        <div class="text-xs text-[#34424d] bg-white px-4 py-2 rounded-full border border-[#dce3de] self-start sm:self-center">
                            <strong class="text-[#1f2d3d]">Catatan:</strong> {{ $arsip->catatan_fisik }}
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <!-- Salinan Digital PDF Akta Cerai (Jika ada) -->
        @if ($arsip->file_akta_pdf)
            <section class="detail-card">
                <div class="detail-card-header py-3.5">
                    <div class="flex items-center gap-2 text-[13px] font-bold text-[#1f2d3d]">
                        <span class="material-symbols-outlined text-[18px] text-secondary">description</span>
                        <span>Salinan Digital PDF Akta Cerai</span>
                    </div>
                    <a href="{{ route('arsip.preview-pdf', $arsip->id) }}" target="_blank" class="text-xs font-bold text-secondary hover:underline whitespace-nowrap">
                        Buka Layar Penuh &nearr;
                    </a>
                </div>
                <div class="w-full h-[460px] sm:h-[540px] bg-[#0f2238]">
                    <iframe src="{{ route('arsip.preview-pdf', $arsip->id) }}" class="w-full h-full border-0"></iframe>
                </div>
            </section>
        @endif

        <!-- KARTU 4: Dokumentasi & Bukti Verifikasi Serah Terima (Jika sudah diserahkan) -->
        @if ($arsip->pengambilan)
            <section class="detail-card">
                <div class="bg-secondary px-6 py-4 text-white flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="material-symbols-outlined text-[24px] text-white shrink-0">verified</span>
                        <div class="min-w-0">
                            <h3 class="text-[14px] font-bold text-white leading-snug">Dokumentasi &amp; Bukti Verifikasi Serah Terima</h3>
                            <p class="text-[11px] text-white/85 mt-0.5">Disahkan oleh petugas Meja III Pengadilan Agama Sumber</p>
                        </div>
                    </div>
                    <span class="text-[11.5px] font-mono font-bold bg-black/20 text-white px-3.5 py-1.5 rounded-full whitespace-nowrap self-start sm:self-center shrink-0">
                        {{ $arsip->pengambilan->tanggal_pengambilan->translatedFormat('d F Y • H:i') }} WIB
                    </span>
                </div>

                <div class="p-6 space-y-5">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4">
                        <div>
                            <span class="text-[11.5px] text-[#65756b] block">Nama Penerima Dokumen:</span>
                            <h4 class="text-[13.5px] font-bold text-[#1f2d3d] mt-1">{{ $arsip->pengambilan->nama_pengambil }}</h4>
                        </div>
                        <div>
                            <span class="text-[11.5px] text-[#65756b] block">NIK Penerima (16 Digit):</span>
                            <h4 class="text-[13.5px] font-mono font-bold text-[#1f2d3d] mt-1">{{ $arsip->pengambilan->nik_pengambil }}</h4>
                        </div>
                        <div>
                            <span class="text-[11.5px] text-[#65756b] block">Kapasitas / Hubungan:</span>
                            <p class="text-[13px] font-bold text-[#1f2d3d] mt-1">{{ $arsip->pengambilan->hubungan_pengambil }}</p>
                        </div>
                        <div>
                            <span class="text-[11.5px] text-[#65756b] block">Petugas Verifikator:</span>
                            <p class="text-[13px] font-bold text-[#1f2d3d] mt-1">{{ $arsip->pengambilan->petugas?->name ?? 'Petugas Loket' }}</p>
                        </div>
                    </div>

                    <!-- Foto Wajah & Berkas -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-1">
                        <div>
                            <span class="text-[11.5px] font-bold text-[#1f2d3d] block mb-2">Foto Wajah Pengambil (Webcam):</span>
                            <div x-data="{ failed: false }" class="relative w-full h-52 sm:h-56 rounded-xl border border-[#e3e8e5] bg-[#f3f5f4] overflow-hidden flex items-center justify-center">
                                <img x-show="!failed" x-on:error="failed = true" src="{{ asset('storage/' . ($arsip->pengambilan->foto_wajah ?: 'pengambilan/wajah/sample_wajah.jpg')) }}" alt="Foto Wajah Pengambil" class="w-full h-full object-cover">
                                <div x-show="failed" x-cloak class="flex flex-col items-center justify-center gap-1.5 text-[#98a39d] p-4 text-center">
                                    <span class="material-symbols-outlined text-[32px]">photo_camera</span>
                                    <span class="text-[11.5px] font-medium">Pratinjau Foto Webcam</span>
                                </div>
                            </div>
                        </div>
                        <div>
                            <span class="text-[11.5px] font-bold text-[#1f2d3d] block mb-2">Foto Berkas / KTP Fisik:</span>
                            <div x-data="{ failed: false }" class="relative w-full h-52 sm:h-56 rounded-xl border border-[#e3e8e5] bg-[#f3f5f4] overflow-hidden flex items-center justify-center">
                                <img x-show="!failed" x-on:error="failed = true" src="{{ asset('storage/' . ($arsip->pengambilan->foto_berkas ?: 'pengambilan/berkas/sample_ktp.jpg')) }}" alt="Foto Berkas / KTP Fisik" class="w-full h-full object-cover">
                                <div x-show="failed" x-cloak class="flex flex-col items-center justify-center gap-1.5 text-[#98a39d] p-4 text-center">
                                    <span class="material-symbols-outlined text-[32px]">badge</span>
                                    <span class="text-[11.5px] font-medium">Pratinjau Foto Berkas / KTP</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <a href="{{ route('pengambilan.tanda-terima', $arsip->id) }}" target="_blank" class="inline-flex items-center gap-2 px-5 py-2.5 bg-secondary hover:bg-[#006d32] text-white rounded-[8px] text-[12.5px] font-bold shadow-sm transition">
                            <span class="material-symbols-outlined text-[18px]">print</span>
                            <span>Cetak Berita Acara &amp; Tanda Terima</span>
                        </a>
                    </div>
                </div>
            </section>
        @endif

    </div>
</div>
@endsection
