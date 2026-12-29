@extends('layouts.app')

@section('title', 'Ubah Data Arsip - ' . $arsip->nomor_akta_cerai)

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

    .arsip-form-card {
        background-color: #ffffff;
        border: 1px solid #e2e7e4;
        border-radius: 14px;
        box-shadow: 0 2px 10px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .arsip-form-header {
        background-color: var(--color-secondary);
        padding: 20px 28px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
    }

    .arsip-form-badge {
        display: inline-block;
        padding: 4px 10px;
        border-radius: 9999px;
        background-color: rgba(0, 0, 0, 0.24);
        color: #ffffff;
        font-size: 10px;
        font-weight: 700;
        letter-spacing: 0.06em;
        text-transform: uppercase;
    }

    .arsip-status-badge {
        display: inline-flex;
        align-items: center;
        padding: 6px 14px;
        border-radius: 9999px;
        font-size: 11.5px;
        font-weight: 700;
        white-space: nowrap;
        flex-shrink: 0;
    }

    .arsip-status-badge--taken {
        background-color: rgba(31, 45, 61, 0.45);
        color: #f8fafc;
    }

    .arsip-status-badge--available {
        background-color: #ffffff;
        color: var(--color-secondary);
    }

    .arsip-form-section-title {
        display: flex;
        align-items: center;
        gap: 8px;
        font-size: 12px;
        font-weight: 800;
        color: var(--color-secondary);
        text-transform: uppercase;
        letter-spacing: 0.03em;
        margin-bottom: 16px;
    }

    .arsip-form-label {
        display: block;
        font-size: 11.5px;
        font-weight: 700;
        color: #243342;
        margin-bottom: 6px;
    }

    .arsip-form-input {
        display: block;
        width: 100%;
        height: 40px;
        padding: 0 13px;
        border: 1px solid #dde2df;
        border-radius: 8px;
        background-color: #eff1f0;
        color: #1f2d3d;
        font-size: 13px;
        font-variant-numeric: tabular-nums;
        transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease;
    }

    .arsip-form-input::placeholder,
    .arsip-form-textarea::placeholder {
        color: #84918a;
        font-weight: 400;
    }

    .arsip-form-input:focus,
    .arsip-form-textarea:focus {
        outline: none;
        background-color: #ffffff;
        border-color: var(--color-secondary);
        box-shadow: 0 0 0 3px rgba(0, 132, 61, 0.12);
    }

    .arsip-form-input--white {
        background-color: #ffffff;
        border-color: #dfe4e1;
    }

    .arsip-form-select {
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

    .arsip-form-party-card {
        background-color: #f3f5f4;
        border: 1px solid #e4e9e6;
        border-radius: 10px;
        padding: 18px 20px;
    }

    .arsip-form-file {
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

    .arsip-form-file::file-selector-button {
        margin-right: 12px;
        padding: 6px 14px;
        border: 1px solid #d5dbd8;
        border-radius: 6px;
        background-color: #eff1f0;
        color: #243342;
        font-size: 12px;
        font-weight: 600;
        cursor: pointer;
        transition: background-color 150ms ease, border-color 150ms ease;
    }

    .arsip-form-file::file-selector-button:hover {
        background-color: #e3e7e5;
        border-color: #c5cdc9;
    }

    .arsip-pdf-info {
        margin-top: 10px;
        display: flex;
        align-items: center;
        gap: 8px;
        padding: 10px 14px;
        border-radius: 8px;
        background-color: #f3f5f4;
        border: 1px solid #e3e8e5;
        font-size: 12px;
        color: #243342;
    }

    .arsip-form-textarea {
        display: block;
        width: 100%;
        min-height: 88px;
        padding: 10px 13px;
        border: 1px solid #dde2df;
        border-radius: 8px;
        background-color: #eff1f0;
        color: #1f2d3d;
        font-size: 13px;
        line-height: 1.5;
        resize: vertical;
        transition: background-color 150ms ease, border-color 150ms ease, box-shadow 150ms ease;
    }

    .arsip-form-btn-cancel {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        height: 40px;
        padding: 0 20px;
        border-radius: 8px;
        background-color: #ecefef;
        color: #1f2d3d;
        font-size: 13px;
        font-weight: 700;
        transition: background-color 150ms ease;
    }

    .arsip-form-btn-cancel:hover {
        background-color: #dfe4e2;
    }

    .arsip-form-btn-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 8px;
        height: 40px;
        padding: 0 22px;
        border-radius: 8px;
        background-color: var(--color-secondary);
        color: #ffffff;
        font-size: 13px;
        font-weight: 700;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.08);
        transition: background-color 150ms ease;
        cursor: pointer;
    }

    .arsip-form-btn-submit:hover {
        background-color: #006d32;
    }
</style>
@endpush

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-6 flex justify-center">
    <div class="w-full max-w-[960px] flex flex-col gap-5">

        <!-- Breadcrumb & Nav -->
        <div class="flex flex-wrap items-center justify-between gap-2 px-0.5">
            <div class="flex items-center gap-2 text-xs text-[#65756b]">
                <a href="{{ route('arsip.index') }}" class="hover:text-secondary font-medium transition-colors">Data Arsip Akta</a>
                <span class="text-[#99a59e]">&rsaquo;</span>
                <span class="text-[#1f2d3d] font-bold">Ubah Data Arsip</span>
            </div>
            <a href="{{ route('arsip.index') }}" class="text-xs font-bold text-[#34424d] hover:text-secondary inline-flex items-center gap-1.5 transition-colors">
                <span>&larr;</span>
                <span>Kembali ke Daftar</span>
            </a>
        </div>

        <div class="arsip-form-card">
            <!-- Header Banner -->
            <div class="arsip-form-header">
                <div class="min-w-0">
                    <span class="arsip-form-badge">
                        Perbarui Register
                    </span>
                    <h1 class="text-lg sm:text-[21px] font-bold text-white mt-2 tracking-tight truncate">Ubah Data Arsip: {{ $arsip->nomor_akta_cerai }}</h1>
                </div>
                <span class="arsip-status-badge {{ $arsip->status === 'Tersedia' ? 'arsip-status-badge--available' : 'arsip-status-badge--taken' }}">
                    {{ $arsip->status }}
                </span>
            </div>

            <form action="{{ route('arsip.update', $arsip->id) }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
                @csrf
                @method('PUT')

                <!-- Section 1: Identitas Akta Cerai & Perkara -->
                <div>
                    <h3 class="arsip-form-section-title">
                        <span class="w-2 h-2 rounded-full bg-secondary shrink-0"></span>
                        <span>1. Identitas Akta Cerai &amp; Perkara</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-4 gap-y-4">
                        <div>
                            <label for="nomor_akta_cerai" class="arsip-form-label">Nomor Akta Cerai <span class="text-[#dc2626]">*</span></label>
                            <input id="nomor_akta_cerai" type="text" name="nomor_akta_cerai" value="{{ old('nomor_akta_cerai', $arsip->nomor_akta_cerai) }}" required
                                class="arsip-form-input font-bold">
                        </div>

                        <div>
                            <label for="nomor_perkara" class="arsip-form-label">Nomor Perkara <span class="text-[#dc2626]">*</span></label>
                            <input id="nomor_perkara" type="text" name="nomor_perkara" value="{{ old('nomor_perkara', $arsip->nomor_perkara) }}" required
                                class="arsip-form-input font-bold">
                        </div>

                        <div>
                            <label for="jenis_perkara" class="arsip-form-label">Jenis Perkara <span class="text-[#dc2626]">*</span></label>
                            <select id="jenis_perkara" name="jenis_perkara" required class="arsip-form-input arsip-form-select">
                                <option value="Cerai Gugat" {{ old('jenis_perkara', $arsip->jenis_perkara) === 'Cerai Gugat' ? 'selected' : '' }}>Cerai Gugat</option>
                                <option value="Cerai Talak" {{ old('jenis_perkara', $arsip->jenis_perkara) === 'Cerai Talak' ? 'selected' : '' }}>Cerai Talak</option>
                            </select>
                        </div>

                        <div>
                            <label for="tahun_perkara" class="arsip-form-label">Tahun Perkara <span class="text-[#dc2626]">*</span></label>
                            <input id="tahun_perkara" type="number" name="tahun_perkara" value="{{ old('tahun_perkara', $arsip->tahun_perkara) }}" required min="1970" max="2100"
                                class="arsip-form-input font-bold">
                        </div>

                        <div>
                            <label for="tanggal_putusan" class="arsip-form-label">Tanggal Putusan</label>
                            <input id="tanggal_putusan" type="date" name="tanggal_putusan" value="{{ old('tanggal_putusan', $arsip->tanggal_putusan?->format('Y-m-d')) }}"
                                class="arsip-form-input">
                        </div>

                        <div>
                            <label for="tanggal_akta_cerai" class="arsip-form-label">Tanggal Akta Cerai</label>
                            <input id="tanggal_akta_cerai" type="date" name="tanggal_akta_cerai" value="{{ old('tanggal_akta_cerai', $arsip->tanggal_akta_cerai?->format('Y-m-d')) }}"
                                class="arsip-form-input">
                        </div>
                    </div>
                </div>

                <!-- Section 2: Pihak Pemilik Akta (Suami & Istri) -->
                <div class="pt-5 border-t border-[#edf0ee]">
                    <h3 class="arsip-form-section-title">
                        <span class="w-2 h-2 rounded-full bg-secondary shrink-0"></span>
                        <span>2. Identitas Para Pihak (Suami &amp; Istri)</span>
                    </h3>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- Suami -->
                        <div class="arsip-form-party-card space-y-3.5">
                            <div class="text-[13px] font-bold text-[#1f2d3d]">Identitas Suami (Tergugat / Pemohon)</div>
                            <div>
                                <label for="nama_suami" class="arsip-form-label">Nama Lengkap Suami <span class="text-[#dc2626]">*</span></label>
                                <input id="nama_suami" type="text" name="nama_suami" value="{{ old('nama_suami', $arsip->nama_suami) }}" required
                                    class="arsip-form-input arsip-form-input--white">
                            </div>
                            <div>
                                <label for="nik_suami" class="arsip-form-label">NIK Suami (16 Digit)</label>
                                <input id="nik_suami" type="text" name="nik_suami" value="{{ old('nik_suami', $arsip->nik_suami) }}" maxlength="16" inputmode="numeric" pattern="[0-9]{16}" title="NIK harus berisi tepat 16 digit angka" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16)"
                                    class="arsip-form-input arsip-form-input--white">
                            </div>
                        </div>

                        <!-- Istri -->
                        <div class="arsip-form-party-card space-y-3.5">
                            <div class="text-[13px] font-bold text-[#1f2d3d]">Identitas Istri (Penggugat / Termohon)</div>
                            <div>
                                <label for="nama_istri" class="arsip-form-label">Nama Lengkap Istri <span class="text-[#dc2626]">*</span></label>
                                <input id="nama_istri" type="text" name="nama_istri" value="{{ old('nama_istri', $arsip->nama_istri) }}" required
                                    class="arsip-form-input arsip-form-input--white">
                            </div>
                            <div>
                                <label for="nik_istri" class="arsip-form-label">NIK Istri (16 Digit)</label>
                                <input id="nik_istri" type="text" name="nik_istri" value="{{ old('nik_istri', $arsip->nik_istri) }}" maxlength="16" inputmode="numeric" pattern="[0-9]{16}" title="NIK harus berisi tepat 16 digit angka" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16)"
                                    class="arsip-form-input arsip-form-input--white">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Posisi Fisik Lemari & Rak Boks -->
                <div class="pt-5 border-t border-[#edf0ee]">
                    <h3 class="arsip-form-section-title">
                        <span class="w-2 h-2 rounded-full bg-secondary shrink-0"></span>
                        <span>3. Penunjuk Lokasi Fisik Rak Boks &amp; Salinan PDF</span>
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="lokasi_rak" class="arsip-form-label">Nama / Nomor Rak <span class="text-[#dc2626]">*</span></label>
                            <input id="lokasi_rak" type="text" name="lokasi_rak" value="{{ old('lokasi_rak', $arsip->lokasi_rak) }}" required
                                class="arsip-form-input font-bold">
                        </div>

                        <div>
                            <label for="lokasi_baris" class="arsip-form-label">Tingkat / Baris Rak</label>
                            <input id="lokasi_baris" type="text" name="lokasi_baris" value="{{ old('lokasi_baris', $arsip->lokasi_baris) }}"
                                class="arsip-form-input">
                        </div>

                        <div>
                            <label for="lokasi_box" class="arsip-form-label">Nomor Box / Ordner</label>
                            <input id="lokasi_box" type="text" name="lokasi_box" value="{{ old('lokasi_box', $arsip->lokasi_box) }}"
                                class="arsip-form-input">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mt-4">
                        <div>
                            <label for="file_akta_pdf" class="arsip-form-label">Perbarui Salinan PDF Akta Cerai (Opsional)</label>
                            <input id="file_akta_pdf" type="file" name="file_akta_pdf" accept="application/pdf" class="arsip-form-file">

                            @if ($arsip->file_akta_pdf)
                                <div class="arsip-pdf-info">
                                    <span class="material-symbols-outlined text-[18px] text-secondary shrink-0">description</span>
                                    <span>File PDF saat ini ada:</span>
                                    <a href="{{ route('arsip.preview-pdf', $arsip->id) }}" target="_blank" class="font-bold underline text-secondary hover:text-[#006d32]">Lihat Pratinjau</a>
                                </div>
                            @endif
                        </div>

                        <div>
                            <label for="catatan_fisik" class="arsip-form-label">Catatan Kondisi Berkas Fisik</label>
                            <textarea id="catatan_fisik" name="catatan_fisik" rows="3"
                                class="arsip-form-textarea">{{ old('catatan_fisik', $arsip->catatan_fisik) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="pt-5 border-t border-[#edf0ee] flex items-center justify-end gap-3">
                    <a href="{{ route('arsip.index') }}" class="arsip-form-btn-cancel">
                        Batal
                    </a>
                    <button type="submit" class="arsip-form-btn-submit">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        <span>Simpan Perubahan Data</span>
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
