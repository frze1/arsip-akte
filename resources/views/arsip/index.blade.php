@extends('layouts.app')

@section('title', 'Data Arsip Akta - Meja III PA Sumber')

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
        --color-tertiary: #176b9b;
        --color-tertiary-container: #e8f2fb;
        --color-on-tertiary: #ffffff;
        --color-on-tertiary-container: #315f85;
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
        --color-inverse-surface: #1f2d3d;
        --color-inverse-on-surface: #f4f6f5;
        --color-outline: #7a8980;
        --color-outline-variant: #dce3de;
        background-color: var(--color-surface);
        color: var(--color-on-surface);
    }

    .arsip-theme .arsip-service-bar,
    .arsip-theme .arsip-search-bar {
        background-color: #ffffff;
        border: 1px solid #e2e7e4;
        border-radius: 14px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.04);
    }

    .arsip-theme .arsip-service-bar {
        padding: 14px 20px;
    }

    .arsip-theme .arsip-service-title {
        display: inline-flex;
        align-items: center;
        gap: 10px;
        font-size: 14px;
        font-weight: 700;
        color: #1f2d3d;
        letter-spacing: -0.01em;
    }

    .arsip-theme .arsip-btn-outline {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 36px;
        padding: 0 14px;
        border: 1px solid #d5dbd8;
        border-radius: 8px;
        background-color: #ffffff;
        color: #34424d;
        font-size: 12.5px;
        font-weight: 600;
        white-space: nowrap;
        transition: background-color 150ms ease, border-color 150ms ease, color 150ms ease;
        cursor: pointer;
    }

    .arsip-theme .arsip-btn-outline:hover {
        background-color: #f4f6f5;
        border-color: #c5cdc9;
        color: #1f2d3d;
    }

    .arsip-theme .arsip-btn-primary {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 36px;
        padding: 0 16px;
        border: 1px solid transparent;
        border-radius: 8px;
        background-color: var(--color-secondary);
        color: #ffffff;
        font-size: 12.5px;
        font-weight: 600;
        white-space: nowrap;
        transition: background-color 150ms ease, box-shadow 150ms ease;
        cursor: pointer;
    }

    .arsip-theme .arsip-btn-primary:hover {
        background-color: #006d32;
    }

    .arsip-theme .arsip-search-bar {
        padding: 12px 14px;
    }

    .arsip-theme .arsip-search-row {
        display: flex;
        flex-direction: column;
        align-items: stretch;
        gap: 10px;
    }

    .arsip-theme .arsip-filter-control {
        min-width: 0;
        height: 40px;
        border: 1px solid transparent;
        border-radius: 9px;
        background-color: #f3f5f4;
        color: #34424d;
        font-size: 13px;
        transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease;
    }

    .arsip-theme .arsip-filter-control::placeholder {
        color: #87928d;
        font-weight: 500;
    }

    .arsip-theme .arsip-filter-control:focus {
        outline: none;
        background-color: #ffffff;
        border-color: var(--color-secondary);
        box-shadow: 0 0 0 3px rgba(0, 132, 61, 0.12);
    }

    .arsip-theme .arsip-select-control {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding: 0 36px 0 14px;
        font-weight: 600;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%235f6f66' stroke-width='2.25' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 15px 15px;
        cursor: pointer;
    }

    .arsip-theme .arsip-search-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 40px;
        padding: 0 20px;
        border-radius: 9px;
        background-color: var(--color-secondary);
        color: #ffffff;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
        flex-shrink: 0;
        transition: background-color 150ms ease;
        cursor: pointer;
    }

    .arsip-theme .arsip-search-submit:hover {
        background-color: #006d32;
    }

    @media (min-width: 1024px) {
        .arsip-theme .arsip-search-row {
            flex-direction: row;
            align-items: center;
        }

        .arsip-theme .arsip-select-status {
            width: 190px;
            flex-shrink: 0;
        }

        .arsip-theme .arsip-select-tahun {
            width: 165px;
            flex-shrink: 0;
        }

        .arsip-theme .arsip-select-jenis {
            width: 180px;
            flex-shrink: 0;
        }
    }

    @media (min-width: 1280px) {
        .arsip-theme .arsip-select-status {
            width: 215px;
        }

        .arsip-theme .arsip-select-tahun {
            width: 185px;
        }

        .arsip-theme .arsip-select-jenis {
            width: 205px;
        }
    }

    .arsip-theme .arsip-status-taken {
        background: #edf0ee;
        color: #54645a;
    }

    .arsip-theme .arsip-location-pill {
        background: #f0f3f1;
        border-color: #e2e8e4;
    }

    .arsip-theme .arsip-type-pill {
        border: 1px solid #cfe6d7;
        background: #eff8f2;
        color: #176b3d;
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

    /* Popup Modal Verifikasi Penyerahan */
    .arsip-theme .arsip-modal-panel {
        background-color: #ffffff;
        border-radius: 14px;
        box-shadow: 0 24px 56px rgba(15, 23, 42, 0.28);
        overflow: hidden;
    }

    .arsip-theme .arsip-modal-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 6px;
        background-color: rgba(0, 0, 0, 0.24);
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.05em;
        text-transform: uppercase;
    }

    .arsip-theme .arsip-modal-summary {
        background-color: #ffffff;
        border-bottom: 1px solid #e6ebe8;
        padding: 14px 24px;
    }

    .arsip-theme .arsip-modal-section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 11.5px;
        font-weight: 800;
        color: #1f2d3d;
        text-transform: uppercase;
        letter-spacing: 0.03em;
    }

    .arsip-theme .arsip-modal-label {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        color: #1f2d3d;
        margin-bottom: 6px;
    }

    .arsip-theme .arsip-modal-input {
        display: block;
        width: 100%;
        height: 40px;
        padding: 0 13px;
        border: 1px solid #dde2df;
        border-radius: 8px;
        background-color: #eff1f0;
        color: #1f2d3d;
        font-size: 12.5px;
        font-variant-numeric: tabular-nums;
        transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease;
    }

    .arsip-theme .arsip-modal-input::placeholder,
    .arsip-theme .arsip-modal-textarea::placeholder {
        color: #87928d;
        font-weight: 400;
    }

    .arsip-theme .arsip-modal-input:focus,
    .arsip-theme .arsip-modal-textarea:focus {
        outline: none;
        background-color: #ffffff;
        border-color: var(--color-secondary);
        box-shadow: 0 0 0 3px rgba(0, 132, 61, 0.12);
    }

    .arsip-theme .arsip-modal-input.is-locked {
        background-color: #edf0ee;
        color: #54645a;
        cursor: not-allowed;
        pointer-events: none;
        user-select: none;
    }

    .arsip-theme .arsip-modal-select {
        appearance: none;
        -webkit-appearance: none;
        -moz-appearance: none;
        padding-right: 36px;
        font-weight: 600;
        background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='16' height='16' viewBox='0 0 24 24' fill='none' stroke='%235f6f66' stroke-width='2.2' stroke-linecap='round' stroke-linejoin='round'%3E%3Cpath d='m6 9 6 6 6-6'/%3E%3C/svg%3E");
        background-repeat: no-repeat;
        background-position: right 12px center;
        background-size: 15px 15px;
        cursor: pointer;
    }

    .arsip-theme .arsip-modal-file {
        display: block;
        width: 100%;
        padding: 7px 10px;
        border: 1px solid #dde2df;
        border-radius: 8px;
        background-color: #ffffff;
        font-size: 12px;
        color: #65756b;
        cursor: pointer;
    }

    .arsip-theme .arsip-modal-file::file-selector-button {
        margin-right: 12px;
        padding: 6px 14px;
        border: 1px solid #d5dbd8;
        border-radius: 6px;
        background-color: #eff1f0;
        color: #1f2d3d;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 150ms ease;
    }

    .arsip-theme .arsip-modal-file::file-selector-button:hover {
        background-color: #e3e7e5;
    }

    .arsip-theme .arsip-modal-textarea {
        display: block;
        width: 100%;
        min-height: 78px;
        padding: 10px 13px;
        border: 1px solid #dde2df;
        border-radius: 8px;
        background-color: #eff1f0;
        color: #1f2d3d;
        font-size: 12.5px;
        line-height: 1.5;
        resize: vertical;
        transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease;
    }

    .arsip-theme .arsip-modal-tab-group {
        display: inline-flex;
        align-items: center;
        background-color: #edf0ee;
        border: 1px solid #dde2df;
        border-radius: 8px;
        padding: 2px;
        flex-shrink: 0;
    }

    .arsip-theme .arsip-modal-tab {
        padding: 5px 10px;
        border-radius: 6px;
        font-size: 11px;
        font-weight: 600;
        color: #5f6f66;
        border: 1px solid transparent;
        white-space: nowrap;
        transition: all 150ms ease;
        cursor: pointer;
    }

    .arsip-theme .arsip-modal-tab.is-active {
        background-color: #ffffff;
        color: #1f2d3d;
        font-weight: 700;
        border-color: rgba(31, 45, 61, 0.55);
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.06);
    }

    .arsip-theme .arsip-modal-btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 40px;
        padding: 0 20px;
        border-radius: 8px;
        background-color: #ecefef;
        color: #1f2d3d;
        font-size: 12.5px;
        font-weight: 700;
        transition: background-color 150ms ease;
        cursor: pointer;
    }

    .arsip-theme .arsip-modal-btn-cancel:hover {
        background-color: #dfe4e2;
    }

    .arsip-theme .arsip-modal-btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        height: 40px;
        padding: 0 20px;
        border-radius: 8px;
        background-color: var(--color-secondary);
        color: #ffffff;
        font-size: 12.5px;
        font-weight: 700;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
        transition: background-color 150ms ease;
        cursor: pointer;
    }

    .arsip-theme .arsip-modal-btn-submit:hover {
        background-color: #006d32;
    }
</style>
@endpush

@section('content')
<div x-data="arsipApp()" x-init="init()" class="w-full px-4 sm:px-6 lg:px-8 py-6 flex flex-col gap-6">

    <!-- Top Visual Accent & Hero Banner (Matching Stitch UI) -->
    <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-4">
        <div class="flex flex-col max-w-3xl">
            <div class="flex flex-wrap items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full bg-secondary text-on-secondary text-xs font-bold uppercase tracking-wider">
                    Loket Meja III • Arsip Fisik
                </span>
                <span class="text-on-surface-variant text-xs flex items-center gap-1">
                    <span class="inline-block w-1.5 h-1.5 rounded-full bg-secondary"></span>
                    Sinkronisasi Register Terverifikasi
                </span>
            </div>
            <h1 class="text-2xl sm:text-3xl font-extrabold text-on-surface tracking-tight">
                Data Arsip Akta
            </h1>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">
                Pencarian letak fisik buku register dan boks lemari arsip untuk verifikasi penyerahan dokumen fisik kepada warga
            </p>
        </div>

        <!-- Quick Metrics Counter & Live Vault Status -->
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-3">
            <div class="bg-white rounded-xl p-3.5 shadow-sm border border-outline-variant/30 flex items-center gap-3 min-w-[220px]">
                <div class="w-11 h-11 rounded-lg bg-secondary-fixed text-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[26px]">inventory_2</span>
                </div>
                <div class="flex flex-col min-w-0">
                    <span class="text-[10px] uppercase tracking-wider text-on-surface-variant font-semibold">Total Register</span>
                    <div class="flex items-baseline gap-1.5">
                        <span class="text-xl font-bold text-on-surface">{{ number_format($stats['total']) }}</span>
                        <span class="text-xs text-secondary font-bold">Berkas</span>
                    </div>
                </div>
            </div>

            <div class="bg-white rounded-xl p-3.5 flex items-center gap-3 shadow-sm border border-outline-variant/30 min-w-[200px]">
                <div class="w-11 h-11 rounded-lg bg-secondary-fixed text-secondary flex items-center justify-center shrink-0">
                    <span class="material-symbols-outlined text-[24px]">shelves</span>
                </div>
                <div class="flex flex-col">
                    <span class="text-[10px] uppercase tracking-wider text-on-surface-variant font-semibold">Siap Diambil</span>
                    <span class="text-xl font-bold text-secondary">{{ number_format($stats['tersedia']) }} Berkas</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Action Bar: Impor, Unduh Template, Tambah Arsip -->
    <div class="arsip-service-bar flex flex-col sm:flex-row sm:items-center justify-between gap-3">
        <div class="flex items-center">
            <span class="arsip-service-title">
                <svg class="w-[18px] h-[18px] text-secondary shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="4" y1="21" x2="4" y2="14"></line>
                    <line x1="4" y1="10" x2="4" y2="3"></line>
                    <line x1="12" y1="21" x2="12" y2="12"></line>
                    <line x1="12" y1="8" x2="12" y2="3"></line>
                    <line x1="20" y1="21" x2="20" y2="16"></line>
                    <line x1="20" y1="12" x2="20" y2="3"></line>
                    <line x1="2" y1="14" x2="6" y2="14"></line>
                    <line x1="10" y1="8" x2="14" y2="8"></line>
                    <line x1="18" y1="16" x2="22" y2="16"></line>
                </svg>
                <span>Menu Pelayanan Arsip:</span>
            </span>
        </div>

        <div class="flex flex-wrap items-center justify-end gap-2.5">
            <a href="{{ route('arsip.template') }}" class="arsip-btn-outline" title="Unduh Format Excel">
                <svg class="w-[15px] h-[15px] text-[#5f6f66] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                    <polyline points="7 10 12 15 17 10"></polyline>
                    <line x1="12" y1="15" x2="12" y2="3"></line>
                </svg>
                <span>Format Excel</span>
            </a>

            <button type="button" @click="openImportModal = true" class="arsip-btn-outline">
                <svg class="w-[15px] h-[15px] text-[#5f6f66] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                    <polyline points="14 2 14 8 20 8"></polyline>
                    <line x1="12" y1="18" x2="12" y2="12"></line>
                    <line x1="9" y1="15" x2="15" y2="15"></line>
                </svg>
                <span>Impor Data Massal</span>
            </button>

            <a href="{{ route('arsip.create') }}" class="arsip-btn-primary">
                <svg class="w-[15px] h-[15px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <line x1="12" y1="5" x2="12" y2="19"></line>
                    <line x1="5" y1="12" x2="19" y2="12"></line>
                </svg>
                <span>Tambah Arsip Baru</span>
            </a>
        </div>
    </div>

    <!-- Omni-Search Bar & Filters Container (Stitch Design) -->
    <div class="arsip-search-bar">
        <form method="GET" action="{{ route('arsip.index') }}">
            <div class="arsip-search-row">
                <div class="relative flex-1 min-w-0">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-[#7b8781]">
                        <svg class="w-[16px] h-[16px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                    </div>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari Nama, NIK, No. Perkara, atau Rak..."
                        class="arsip-filter-control w-full pl-10 pr-4 font-medium">
                </div>

                <label class="sr-only" for="arsip-status">Status pengambilan</label>
                <select id="arsip-status" name="status" onchange="this.form.submit()" class="arsip-filter-control arsip-select-control arsip-select-status w-full">
                    <option value="">Semua Status</option>
                    <option value="Tersedia" {{ request('status') === 'Tersedia' ? 'selected' : '' }}>Tersedia di Rak</option>
                    <option value="Sudah Diambil" {{ request('status') === 'Sudah Diambil' ? 'selected' : '' }}>Sudah Diambil</option>
                </select>

                <label class="sr-only" for="arsip-tahun">Tahun perkara</label>
                <select id="arsip-tahun" name="tahun" onchange="this.form.submit()" class="arsip-filter-control arsip-select-control arsip-select-tahun w-full">
                    <option value="">Semua Tahun</option>
                    @foreach ($availableYears as $yr)
                        <option value="{{ $yr }}" {{ request('tahun') == $yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                    @endforeach
                </select>

                <label class="sr-only" for="arsip-jenis">Jenis perkara</label>
                <select id="arsip-jenis" name="jenis_perkara" onchange="this.form.submit()" class="arsip-filter-control arsip-select-control arsip-select-jenis w-full">
                    <option value="">Semua Jenis</option>
                    <option value="Cerai Gugat" {{ request('jenis_perkara') === 'Cerai Gugat' ? 'selected' : '' }}>Cerai Gugat</option>
                    <option value="Cerai Talak" {{ request('jenis_perkara') === 'Cerai Talak' ? 'selected' : '' }}>Cerai Talak</option>
                </select>

                <div class="flex flex-col sm:flex-row gap-2 shrink-0">
                    <button type="submit" class="arsip-search-submit w-full lg:w-auto">
                        <svg class="w-[15px] h-[15px] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <circle cx="11" cy="11" r="8"></circle>
                            <line x1="21" y1="21" x2="16.65" y2="16.65"></line>
                        </svg>
                        <span>Cari Berkas</span>
                    </button>

                    @if(request()->anyFilled(['q', 'status', 'tahun', 'jenis_perkara']))
                        <a href="{{ route('arsip.index') }}" class="flex items-center justify-center h-[40px] px-3.5 rounded-[9px] bg-[#f3f5f4] hover:bg-[#e5e9e7] text-[#34424d] text-[13px] font-semibold transition whitespace-nowrap" title="Reset Filter">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Data Table Container (Matching Stitch Daftar Pencarian) -->
    <div class="bg-surface-container-lowest rounded-xl shadow-sm border border-outline-variant/30 overflow-hidden">
        
        <div class="px-5 py-3.5 border-b border-surface-container flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-surface-container-low/50">
            <div>
                <h2 class="text-xs sm:text-sm font-bold text-on-surface uppercase tracking-wide">Hasil Penelusuran Register Akta</h2>
                <p class="text-[11px] text-on-surface-variant">Menampilkan {{ $arsipList->firstItem() ?? 0 }} - {{ $arsipList->lastItem() ?? 0 }} dari total {{ $arsipList->total() }} berkas</p>
            </div>
            
            <div class="flex flex-wrap items-center gap-3 text-xs text-on-surface-variant">
                <span class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-secondary animate-pulse"></span>
                    <strong class="text-secondary font-bold">Tersedia</strong>
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
                    <span>Sudah Diserahkan</span>
                </span>
                <a href="{{ route('arsip.trash') }}" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg border border-outline-variant/50 bg-white hover:bg-surface-container text-[11px] font-semibold text-on-surface-variant hover:text-on-surface transition" title="Lihat Arsip Terhapus">
                    <span class="material-symbols-outlined text-[15px]">delete_sweep</span>
                    <span>Arsip Terhapus</span>
                </a>
            </div>
        </div>

        @if ($arsipList->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-surface-container bg-surface-container/60 text-[11px] font-bold text-on-surface uppercase tracking-wider">
                            <th class="py-3 px-4">No. Register &amp; Perkara</th>
                            <th class="py-3 px-4">Pihak Berperkara</th>
                            <th class="py-3 px-4">Lokasi Fisik Rak Boks</th>
                            <th class="py-3 px-4">Status &amp; Salinan PDF</th>
                            <th class="py-3 px-4 text-right">Tindakan Verifikasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container text-xs">
                        @foreach ($arsipList as $arsip)
                            <tr class="hover:bg-surface-container-low/60 transition group">
                                
                                <!-- No. Register & Perkara -->
                                <td class="py-3.5 px-4 align-top">
                                    <div class="font-mono font-bold text-on-surface text-sm">
                                        {{ $arsip->nomor_akta_cerai }}
                                    </div>
                                    <div class="text-[11px] font-mono text-on-surface-variant mt-0.5">
                                        Perkara: <span class="font-semibold text-secondary">{{ $arsip->nomor_perkara }}</span>
                                    </div>
                                    <div class="mt-1 flex items-center gap-1.5">
                                        <span class="arsip-type-pill inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold">
                                            {{ $arsip->jenis_perkara }}
                                        </span>
                                        <span class="text-[10px] text-on-surface-variant">Tahun {{ $arsip->tahun_perkara }}</span>
                                    </div>
                                </td>

                                <!-- Pihak Berperkara -->
                                <td class="py-3.5 px-4 align-top">
                                    <div class="space-y-1">
                                        <div>
                                            <span class="text-[10px] text-on-surface-variant uppercase font-semibold">Suami:</span>
                                            <span class="font-bold text-on-surface ml-1">{{ $arsip->nama_suami }}</span>
                                            @if($arsip->nik_suami)
                                                <span class="text-[10px] font-mono text-on-surface-variant block">NIK: {{ $arsip->nik_suami }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-on-surface-variant uppercase font-semibold">Istri:</span>
                                            <span class="font-bold text-on-surface ml-1">{{ $arsip->nama_istri }}</span>
                                            @if($arsip->nik_istri)
                                                <span class="text-[10px] font-mono text-on-surface-variant block">NIK: {{ $arsip->nik_istri }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Lokasi Fisik Rak Boks (Prominent Badge) -->
                                <td class="py-3.5 px-4 align-top">
                                    <div class="arsip-location-pill inline-flex items-center gap-1.5 px-2.5 py-1.5 rounded-xl border">
                                        <span class="material-symbols-outlined text-[17px] text-secondary">inventory_2</span>
                                        <span class="text-xs font-bold text-on-surface">{{ $arsip->lokasi_rak }}</span>
                                        <span class="text-[10px] text-on-surface-variant font-medium">
                                            <span>{{ $arsip->lokasi_baris ?? 'Baris -' }}</span>
                                            <span>&bull;</span>
                                            <span>{{ $arsip->lokasi_box ?? 'Box -' }}</span>
                                        </span>
                                    </div>
                                    @if($arsip->catatan_fisik)
                                        <p class="text-[10px] text-on-surface-variant mt-1 max-w-[200px] truncate" title="{{ $arsip->catatan_fisik }}">
                                            Ket: {{ $arsip->catatan_fisik }}
                                        </p>
                                    @endif
                                </td>

                                <!-- Status & Salinan PDF -->
                                <td class="py-3.5 px-4 align-top">
                                    <div class="space-y-1.5">
                                        @if ($arsip->status === 'Tersedia')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-bold bg-secondary text-on-secondary shadow-xs">
                                                <span class="w-1.5 h-1.5 rounded-full bg-surface-bright animate-pulse"></span>
                                                Tersedia di Rak
                                            </span>
                                        @else
                                            <span class="arsip-status-taken inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold">
                                                <span class="material-symbols-outlined text-[14px] text-secondary">check_circle</span>
                                                Sudah Diambil
                                            </span>
                                        @endif

                                        <!-- PDF Preview Button -->
                                        <div>
                                            @if ($arsip->file_akta_pdf)
                                                <button @click="openPdfViewer('{{ route('arsip.preview-pdf', $arsip->id) }}', '{{ $arsip->nomor_akta_cerai }}')"
                                                    class="inline-flex items-center gap-1 text-[11px] font-bold text-secondary hover:underline cursor-pointer">
                                                    <span class="material-symbols-outlined text-[15px]">picture_as_pdf</span>
                                                    <span>[PDF] Pratinjau PDF</span>
                                                </button>
                                            @else
                                                <span class="text-[10px] text-outline italic">PDF belum ada</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Tindakan Verifikasi (Actions) -->
                                <td class="py-3.5 px-4 align-top text-right">
                                    <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                        @if ($arsip->status === 'Tersedia')
                                            <!-- Button: Proses Pengambilan (Primary Action) -->
                                            <button @click="openPengambilanModal({{ $arsip->id }}, '{{ addslashes($arsip->nomor_akta_cerai) }}', '{{ addslashes($arsip->nomor_perkara) }}', '{{ addslashes($arsip->nama_suami) }}', '{{ addslashes($arsip->nama_istri) }}', '{{ addslashes($arsip->lokasi_lengkap) }}', '{{ addslashes($arsip->nik_suami ?? '') }}', '{{ addslashes($arsip->nik_istri ?? '') }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-secondary hover:bg-secondary/90 text-on-secondary font-bold rounded-lg text-xs shadow-xs transition cursor-pointer">
                                                <span class="material-symbols-outlined text-[16px]">how_to_reg</span>
                                                <span>Proses Ambil</span>
                                            </button>
                                        @else
                                            <!-- Button: Cetak Tanda Terima / Bukti -->
                                            <a href="{{ route('pengambilan.tanda-terima', $arsip->id) }}" target="_blank"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-white hover:bg-surface-container text-on-surface font-bold rounded-lg text-xs border border-outline-variant/50 transition shadow-xs">
                                                <span class="material-symbols-outlined text-[16px]">receipt_long</span>
                                                <span>Tanda Terima</span>
                                            </a>
                                        @endif

                                        <!-- Detail Button -->
                                        <a href="{{ route('arsip.show', $arsip->id) }}" class="p-1.5 text-on-surface-variant hover:text-secondary hover:bg-surface-container rounded-lg transition" title="Lihat Detail Lengkap">
                                            <span class="material-symbols-outlined text-[18px]">visibility</span>
                                        </a>

                                        <!-- Edit Button -->
                                        <a href="{{ route('arsip.edit', $arsip->id) }}" class="p-1.5 text-on-surface-variant hover:text-secondary hover:bg-surface-container rounded-lg transition" title="Ubah Data Arsip">
                                            <span class="material-symbols-outlined text-[18px]">edit</span>
                                        </a>

                                        <!-- Delete Button -->
                                        <form action="{{ route('arsip.destroy', $arsip->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data arsip ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-outline hover:text-error hover:bg-error-container rounded-lg transition cursor-pointer" title="Hapus Arsip">
                                                <span class="material-symbols-outlined text-[18px]">delete</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>

                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="p-4 border-t border-surface-container bg-surface-container-low/40">
                {{ $arsipList->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="py-16 px-4 text-center">
                <div class="w-16 h-16 rounded-2xl bg-surface-container text-on-surface-variant flex items-center justify-center mx-auto mb-3">
                    <span class="material-symbols-outlined text-[32px]">folder_off</span>
                </div>
                <h3 class="text-base font-bold text-on-surface">Tidak ada data arsip yang cocok</h3>
                <p class="text-xs text-on-surface-variant max-w-md mx-auto mt-1">
                    Coba gunakan kata kunci pencarian lain, periksa kembali nomor perkara atau nama pihak perkara.
                </p>
                @if(request()->anyFilled(['q', 'status', 'tahun', 'jenis_perkara']))
                    <a href="{{ route('arsip.index') }}" class="mt-4 inline-flex items-center px-4 py-2 rounded-xl text-xs font-bold bg-secondary text-on-secondary hover:bg-secondary/90 shadow transition">
                        Reset Semua Filter Pencarian
                    </a>
                @endif
            </div>
        @endif

    </div>

    <!-- ============================================================= -->
    <!-- MODAL 1: FORMULIR VERIFIKASI & SERAH TERIMA (STITCH FORM)    -->
    <!-- ============================================================= -->
    <div x-show="modalPengambilan" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Backdrop -->
            <div x-show="modalPengambilan" @click="closePengambilanModal()" class="fixed inset-0 z-40 bg-[#2b3a4a]/60 backdrop-blur-[2px] transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal Panel -->
            <div x-show="modalPengambilan" class="arsip-modal-panel relative z-50 inline-block align-bottom text-left transform transition-all sm:my-8 sm:align-middle sm:max-w-[660px] sm:w-full">

                <!-- Modal Official Header Bar -->
                <div class="bg-secondary px-6 py-5 text-white flex items-start justify-between gap-4">
                    <div class="min-w-0">
                        <span class="arsip-modal-badge">
                            Tahap Akhir &bull; Serah Terima Fisik
                        </span>
                        <h3 class="text-[19px] sm:text-[21px] font-bold text-white mt-2 tracking-tight leading-snug">Formulir Verifikasi Penyerahan Akta Cerai</h3>
                    </div>
                    <button type="button" @click="closePengambilanModal()" class="text-white/90 hover:text-white hover:bg-white/15 p-1.5 rounded-lg transition cursor-pointer shrink-0">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <!-- Archival Physical Storage Summary Banner -->
                <div class="arsip-modal-summary text-xs">
                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="space-y-1">
                            <div>
                                <span class="text-[#65756b]">No. Akta Cerai:</span>
                                <span class="font-mono font-bold text-[#1f2d3d] ml-1.5" x-text="selectedArsip.nomor_akta"></span>
                            </div>
                            <div class="text-[11.5px] text-[#65756b]">
                                Pihak Perkara: <strong class="text-[#1f2d3d]" x-text="selectedArsip.suami"></strong> &amp; <strong class="text-[#1f2d3d]" x-text="selectedArsip.istri"></strong>
                            </div>
                        </div>
                        <div class="sm:text-right shrink-0">
                            <span class="text-[#65756b]">Posisi Fisik Blanko:</span>
                            <span class="font-bold text-secondary ml-1.5" x-text="selectedArsip.lokasi"></span>
                        </div>
                    </div>
                </div>

                <!-- Form Body -->
                <form :action="'/arsip/' + selectedArsip.id + '/ambil'" method="POST" enctype="multipart/form-data" @submit="validatePengambilanForm($event)" class="p-6 space-y-5">
                    @csrf

                    <!-- Inline Validation Alert (Modal tetap terbuka saat ada error) -->
                    <div x-show="formError" x-cloak class="flex items-start gap-2.5 p-3.5 rounded-xl bg-error-container text-on-error-container border border-error/30 text-xs font-semibold">
                        <span class="material-symbols-outlined text-[18px] shrink-0 text-error">error</span>
                        <span x-text="formError"></span>
                    </div>

                    <!-- 1. Kapasitas & Hak Penerima Dokumen -->
                    <div class="space-y-2.5">
                        <label class="arsip-modal-section-title">
                            <span class="w-2 h-2 rounded-full bg-secondary shrink-0"></span>
                            <span>1. Kapasitas Penerima Dokumen</span>
                            <span class="text-[#dc2626]">*</span>
                        </label>
                        <select name="hubungan_pengambil" x-model="hubunganPengambil" @change="syncPengambilByHubungan()" required class="arsip-modal-input arsip-modal-select">
                            <option value="Pihak Berperkara Langsung (Prinsipal - Suami)">Pihak Berperkara Langsung (Prinsipal - Suami)</option>
                            <option value="Pihak Berperkara Langsung (Prinsipal - Istri)">Pihak Berperkara Langsung (Prinsipal - Istri)</option>
                            <option value="Kuasa Hukum / Advokat (Surat Kuasa Khusus)">Kuasa Hukum / Advokat (Surat Kuasa Khusus)</option>
                            <option value="Keluarga Berkuasa Resmi (Surat Kuasa Insidentil)">Keluarga Berkuasa Resmi (Surat Kuasa Insidentil)</option>
                            <option value="Pihak Lain Berdasarkan Penetapan Pengadilan">Pihak Lain Berdasarkan Penetapan Pengadilan</option>
                        </select>
                    </div>

                    <!-- 2. Identitas Lengkap Penerima -->
                    <div class="space-y-3.5">
                        <label class="arsip-modal-section-title">
                            <span class="w-2 h-2 rounded-full bg-secondary shrink-0"></span>
                            <span>2. Identitas Lengkap Pengambil Dokumen</span>
                        </label>

                        <div>
                            <label class="arsip-modal-label">
                                Nama Lengkap Pengambil (Sesuai KTP-el) <span class="text-[#dc2626]">*</span>
                            </label>
                            <input type="text" name="nama_pengambil" x-model="namaInput" :readonly="isPrinsipal" required placeholder="Contoh: Siti Aminah / Ahmad Fauzi"
                                class="arsip-modal-input font-semibold"
                                :class="isPrinsipal ? 'is-locked' : ''">
                            <span x-show="isPrinsipal" class="text-[10.5px] text-secondary font-medium block mt-1">
                                *Otomatis terisi &amp; dikunci sesuai data arsip pihak perkara.
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3.5">
                            <!-- NIK (16 digit validation) -->
                            <div>
                                <label class="arsip-modal-label">
                                    NIK Pengambil (16 Digit) <span class="text-[#dc2626]">*</span>
                                </label>
                                <input type="text" name="nik_pengambil" x-model="nikInput" @input="validateNik()" :readonly="isNikLocked" maxlength="16" required placeholder="3209xxxxxxxxxxxx"
                                    class="arsip-modal-input font-mono font-semibold"
                                    :class="[(nikInput.length === 16 ? '!border-secondary' : ''), isNikLocked ? 'is-locked' : '']">
                                <div class="flex items-center justify-between text-[10.5px] mt-1">
                                    <span :class="nikInput.length === 16 ? 'text-secondary font-bold' : 'text-[#65756b]'">
                                        <span x-text="nikInput.length">0</span> / 16 Digit
                                    </span>
                                    <span x-show="nikInput.length === 16" class="text-secondary font-bold">✓ Format NIK Sesuai</span>
                                </div>
                            </div>

                            <!-- Nomor HP -->
                            <div>
                                <label class="arsip-modal-label">Nomor WhatsApp / HP</label>
                                <input type="tel" name="nomor_hp" placeholder="08xxxxxxxxxx"
                                    class="arsip-modal-input">
                            </div>
                        </div>
                    </div>

                    <!-- 3. Dokumentasi Wajah Pengambil (Webcam & File) -->
                    <div class="border border-[#e3e8e5] rounded-xl p-4 sm:p-5 bg-[#f4f6f5] space-y-3.5">
                        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2.5">
                            <div class="flex items-start gap-2.5 min-w-0">
                                <span class="material-symbols-outlined text-secondary text-[20px] mt-0.5 shrink-0">photo_camera</span>
                                <div class="min-w-0">
                                    <label class="text-[12.5px] font-bold text-[#1f2d3d] block leading-snug">
                                        Foto Wajah Penerima Dokumen <span class="text-[#dc2626]">*</span>
                                    </label>
                                    <p class="text-[11px] text-[#65756b] mt-0.5">Jepret langsung via Webcam PC atau buka Galeri di Smartphone.</p>
                                </div>
                            </div>

                            <!-- Toggle Source -->
                            <div class="arsip-modal-tab-group self-start sm:self-center">
                                <button type="button" @click="cameraTab = 'webcam'; startWebcam()" :class="cameraTab === 'webcam' ? 'is-active' : ''" class="arsip-modal-tab">
                                    Webcam PC
                                </button>
                                <button type="button" @click="cameraTab = 'file'; stopWebcam()" :class="cameraTab === 'file' ? 'is-active' : ''" class="arsip-modal-tab">
                                    Unggah Berkas / HP
                                </button>
                            </div>
                        </div>

                        <!-- Webcam Stream & Snapshot -->
                        <div x-show="cameraTab === 'webcam'" class="space-y-2">
                            <div x-show="!webcamCaptured" class="relative rounded-xl overflow-hidden bg-black aspect-video max-h-52 flex items-center justify-center">
                                <video x-ref="videoElement" autoplay playsinline class="w-full h-full object-cover"></video>
                                <div x-show="!webcamActive" class="absolute inset-0 flex flex-col items-center justify-center bg-[#1f2d3d]/85 p-4 text-center">
                                    <span class="material-symbols-outlined text-[32px] text-secondary-fixed mb-1">videocam_off</span>
                                    <span class="text-xs font-bold text-white">Webcam Belum Aktif</span>
                                    <button type="button" @click="startWebcam()" class="mt-2 px-3.5 py-1.5 bg-secondary text-white rounded-lg text-xs font-bold hover:bg-[#006d32] transition cursor-pointer">
                                        Aktifkan Kamera Webcam
                                    </button>
                                </div>
                            </div>

                            <div x-show="webcamActive && !webcamCaptured" class="flex justify-center">
                                <button type="button" @click="captureWebcam()" class="px-4 py-2 bg-secondary hover:bg-[#006d32] text-white font-bold text-xs rounded-lg shadow flex items-center gap-2 cursor-pointer">
                                    <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                                    <span>Ambil Foto Wajah</span>
                                </button>
                            </div>

                            <!-- Snapshot Preview -->
                            <div x-show="webcamCaptured" class="space-y-2">
                                <div class="relative rounded-xl overflow-hidden bg-[#edf0ee] aspect-video max-h-52 flex items-center justify-center border-2 border-secondary">
                                    <img :src="webcamSnapshotData" class="w-full h-full object-cover">
                                    <span class="absolute top-2 right-2 bg-secondary text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow">
                                        Foto Wajah Tersimpan
                                    </span>
                                </div>
                                <div class="flex justify-center">
                                    <button type="button" @click="retakeWebcam()" class="px-3.5 py-1.5 bg-white border border-[#d5dbd8] hover:bg-[#edf0ee] text-[#1f2d3d] text-xs font-bold rounded-lg flex items-center gap-1.5 cursor-pointer">
                                        <span class="material-symbols-outlined text-[16px]">refresh</span>
                                        <span>Foto Ulang</span>
                                    </button>
                                </div>
                            </div>

                            <canvas x-ref="canvasElement" class="hidden"></canvas>
                            <input type="hidden" name="foto_wajah_webcam" :value="webcamSnapshotData">
                        </div>

                        <!-- File Upload Option -->
                        <div x-show="cameraTab === 'file'" class="space-y-1.5">
                            <input type="file" name="foto_wajah_file" x-ref="fotoWajahFile" accept="image/*" capture="user" class="arsip-modal-file">
                            <span class="text-[10.5px] italic text-[#65756b] block">*Kompresi otomatis maksimal 2 MB di server.</span>
                        </div>
                    </div>

                    <!-- 4. Foto Berkas Pendukung (KTP / Surat Kuasa) -->
                    <div>
                        <label class="arsip-modal-label">
                            Foto Berkas Pendukung (KTP Pengambil / Surat Kuasa) <span class="text-[#dc2626]">*</span>
                        </label>
                        <input type="file" name="foto_berkas_file" x-ref="fotoBerkasFile" accept="image/*,application/pdf" required class="arsip-modal-file">
                        <span class="text-[10.5px] italic text-[#65756b] block mt-1.5">*Wajib unggah foto/scan bukti fisik KTP-el atau Surat Kuasa asli.</span>
                    </div>

                    <!-- 5. Catatan -->
                    <div>
                        <label class="arsip-modal-label">Catatan Verifikasi Meja Loket</label>
                        <textarea name="catatan" rows="2" placeholder="Catatan kondisi fisik blanko atau keterangan kuasa..."
                            class="arsip-modal-textarea"></textarea>
                    </div>

                    <!-- Modal Actions -->
                    <div class="pt-4 border-t border-[#edf0ee] flex items-center justify-end gap-2.5">
                        <button type="button" @click="closePengambilanModal()" class="arsip-modal-btn-cancel">
                            Batal
                        </button>
                        <button type="submit" class="arsip-modal-btn-submit">
                            <span class="material-symbols-outlined text-[18px]">check_circle</span>
                            <span>Sahkan &amp; Simpan Penyerahan</span>
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

    <!-- ============================================================= -->
    <!-- MODAL 2: PRATINJAU PDF DOKUMEN (INLINE PREVIEW)               -->
    <!-- ============================================================= -->
    <div x-show="modalPdf" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-6">
            <div x-show="modalPdf" @click="modalPdf = false" class="fixed inset-0 bg-inverse-surface/70 backdrop-blur-xs transition-opacity"></div>

            <div x-show="modalPdf" class="relative bg-surface-container-lowest rounded-2xl overflow-hidden shadow-2xl max-w-4xl w-full border border-outline-variant flex flex-col h-[85vh]">
                <!-- Header -->
                <div class="bg-secondary text-on-secondary px-5 py-3 flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-2">
                        <span class="material-symbols-outlined text-[20px] text-secondary-fixed">picture_as_pdf</span>
                        <span class="text-xs font-bold" x-text="'Salinan Digital PDF: ' + pdfTitle"></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a :href="pdfUrl" target="_blank" class="text-xs text-on-secondary hover:underline px-2 py-1 bg-white/10 rounded">
                            Buka di Tab Baru
                        </a>
                        <button @click="modalPdf = false" class="text-on-secondary hover:bg-white/10 p-1 rounded-lg cursor-pointer">
                            <span class="material-symbols-outlined text-[20px]">close</span>
                        </button>
                    </div>
                </div>

                <!-- PDF Embedded View -->
                <div class="flex-1 w-full bg-surface-container">
                    <iframe :src="pdfUrl" class="w-full h-full border-0"></iframe>
                </div>
            </div>
        </div>
    </div>

    <!-- ============================================================= -->
    <!-- MODAL 3: IMPOR EXCEL / CSV MASSAL                            -->
    <!-- ============================================================= -->
    <div x-show="openImportModal" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen p-4 text-center">
            <div x-show="openImportModal" @click="openImportModal = false" class="fixed inset-0 bg-inverse-surface/60 backdrop-blur-xs"></div>

            <div x-show="openImportModal" class="relative bg-surface-container-lowest rounded-2xl overflow-hidden shadow-2xl max-w-lg w-full border border-outline-variant/40 text-left p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-surface-container pb-3">
                    <div class="flex items-center gap-2.5">
                        <div class="w-10 h-10 rounded-xl bg-primary-container text-secondary flex items-center justify-center shadow-xs">
                            <span class="material-symbols-outlined text-[24px]">upload_file</span>
                        </div>
                        <div>
                            <h3 class="text-sm font-bold text-on-surface">Impor Data Massal Excel/CSV</h3>
                            <p class="text-[11px] text-on-surface-variant">Migrasi register ribuan akta cerai lama ke MySQL</p>
                        </div>
                    </div>
                    <button @click="openImportModal = false" class="text-on-surface-variant hover:text-on-surface text-lg cursor-pointer">&times;</button>
                </div>

                <div class="bg-primary-container rounded-xl p-3 text-xs text-on-surface border border-secondary/20">
                    <strong class="font-bold text-secondary">Panduan Format Impor:</strong>
                    <ul class="list-disc list-inside mt-1 space-y-0.5 text-[11px] text-on-surface-variant">
                        <li>Unduh format resmi template Excel di bawah ini.</li>
                        <li>Format didukung: <code>.xlsx</code>, <code>.xls</code>, atau <code>.csv</code>.</li>
                        <li>Proses menggunakan chunk batch 500 baris untuk kecepatan optimal.</li>
                    </ul>
                </div>

                <form action="{{ route('arsip.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">Pilih File Excel / CSV</label>
                        <input type="file" name="file_excel" accept=".xlsx, .xls, .csv" required
                            class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-secondary file:text-on-secondary hover:file:bg-secondary/90 border border-outline-variant rounded-xl p-1 bg-surface-container">
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <a href="{{ route('arsip.template') }}" class="text-xs font-bold text-secondary hover:underline flex items-center gap-1">
                            <span class="material-symbols-outlined text-[17px]">download</span>
                            <span>Unduh Template</span>
                        </a>

                        <div class="flex items-center gap-2">
                            <button type="button" @click="openImportModal = false" class="px-3.5 py-2 bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-bold rounded-xl cursor-pointer">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-secondary hover:bg-secondary/90 text-on-secondary text-xs font-bold rounded-xl shadow cursor-pointer">
                                Mulai Impor
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function arsipApp() {
    return {
        modalPengambilan: false,
        modalPdf: false,
        openImportModal: false,

        pdfUrl: '',
        pdfTitle: '',

        selectedArsip: {
            id: null,
            nomor_akta: '',
            nomor_perkara: '',
            suami: '',
            istri: '',
            lokasi: '',
            nik_suami: '',
            nik_istri: ''
        },

        hubunganPengambil: 'Pihak Berperkara Langsung (Prinsipal - Suami)',
        namaInput: '',
        nikInput: '',
        formError: '',

        cameraTab: 'webcam',
        webcamActive: false,
        webcamCaptured: false,
        webcamSnapshotData: '',
        mediaStream: null,

        init() {
            @if(session('cetak_id'))
                window.open("{{ route('pengambilan.tanda-terima', session('cetak_id')) }}", "_blank");
            @endif
        },

        openPdfViewer(url, title) {
            this.pdfUrl = url;
            this.pdfTitle = title;
            this.modalPdf = true;
        },

        get isPrinsipal() {
            return this.hubunganPengambil === 'Pihak Berperkara Langsung (Prinsipal - Suami)'
                || this.hubunganPengambil === 'Pihak Berperkara Langsung (Prinsipal - Istri)';
        },

        get isNikLocked() {
            if (this.hubunganPengambil === 'Pihak Berperkara Langsung (Prinsipal - Suami)') {
                return Boolean(this.selectedArsip.nik_suami);
            }
            if (this.hubunganPengambil === 'Pihak Berperkara Langsung (Prinsipal - Istri)') {
                return Boolean(this.selectedArsip.nik_istri);
            }
            return false;
        },

        syncPengambilByHubungan() {
            if (this.hubunganPengambil === 'Pihak Berperkara Langsung (Prinsipal - Suami)') {
                this.namaInput = this.selectedArsip.suami || '';
                this.nikInput = (this.selectedArsip.nik_suami || '').replace(/[^0-9]/g, '').slice(0, 16);
            } else if (this.hubunganPengambil === 'Pihak Berperkara Langsung (Prinsipal - Istri)') {
                this.namaInput = this.selectedArsip.istri || '';
                this.nikInput = (this.selectedArsip.nik_istri || '').replace(/[^0-9]/g, '').slice(0, 16);
            } else {
                this.namaInput = '';
                this.nikInput = '';
            }
        },

        openPengambilanModal(id, nomor_akta, nomor_perkara, suami, istri, lokasi, nik_suami = '', nik_istri = '') {
            this.selectedArsip = { id, nomor_akta, nomor_perkara, suami, istri, lokasi, nik_suami, nik_istri };
            this.hubunganPengambil = 'Pihak Berperkara Langsung (Prinsipal - Suami)';
            this.syncPengambilByHubungan();
            this.formError = '';
            this.webcamCaptured = false;
            this.webcamSnapshotData = '';
            this.cameraTab = 'webcam';
            if (this.$refs.fotoWajahFile) this.$refs.fotoWajahFile.value = '';
            if (this.$refs.fotoBerkasFile) this.$refs.fotoBerkasFile.value = '';
            this.modalPengambilan = true;

            this.$nextTick(() => {
                this.startWebcam();
            });
        },

        validatePengambilanForm(event) {
            this.formError = '';

            if (this.nikInput.length !== 16) {
                event.preventDefault();
                this.formError = 'NIK Pengambil wajib diisi tepat 16 digit angka.';
                alert(this.formError);
                return;
            }

            const hasWajahFile = this.$refs.fotoWajahFile && this.$refs.fotoWajahFile.files && this.$refs.fotoWajahFile.files.length > 0;
            const hasWajahWebcam = Boolean(this.webcamSnapshotData);
            if (!hasWajahFile && !hasWajahWebcam) {
                event.preventDefault();
                this.formError = 'Foto Wajah Penerima Dokumen wajib diambil melalui webcam atau diunggah dari berkas.';
                alert(this.formError);
                return;
            }

            const hasBerkasFile = this.$refs.fotoBerkasFile && this.$refs.fotoBerkasFile.files && this.$refs.fotoBerkasFile.files.length > 0;
            if (!hasBerkasFile) {
                event.preventDefault();
                this.formError = 'Foto Berkas Pendukung (KTP Pengambil / Surat Kuasa) wajib diunggah.';
                alert(this.formError);
                return;
            }
        },

        closePengambilanModal() {
            this.stopWebcam();
            this.modalPengambilan = false;
        },

        validateNik() {
            this.nikInput = this.nikInput.replace(/[^0-9]/g, '').slice(0, 16);
        },

        async startWebcam() {
            if (this.mediaStream) {
                return;
            }

            try {
                const stream = await navigator.mediaDevices.getUserMedia({
                    video: { width: { ideal: 1280 }, height: { ideal: 720 }, facingMode: 'user' },
                    audio: false
                });
                this.mediaStream = stream;
                if (this.$refs.videoElement) {
                    this.$refs.videoElement.srcObject = stream;
                }
                this.webcamActive = true;
            } catch (err) {
                console.warn('Webcam tidak tersedia: ', err);
                this.webcamActive = false;
                this.cameraTab = 'file';
            }
        },

        stopWebcam() {
            if (this.mediaStream) {
                this.mediaStream.getTracks().forEach(track => track.stop());
                this.mediaStream = null;
            }
            this.webcamActive = false;
        },

        captureWebcam() {
            const video = this.$refs.videoElement;
            const canvas = this.$refs.canvasElement;
            if (!video || !canvas) return;

            canvas.width = video.videoWidth || 640;
            canvas.height = video.videoHeight || 480;
            const ctx = canvas.getContext('2d');
            ctx.drawImage(video, 0, 0, canvas.width, canvas.height);

            this.webcamSnapshotData = canvas.toDataURL('image/jpeg', 0.85);
            this.webcamCaptured = true;
            this.stopWebcam();
        },

        retakeWebcam() {
            this.webcamCaptured = false;
            this.webcamSnapshotData = '';
            this.startWebcam();
        }
    };
}
</script>
@endpush
