@extends('layouts.app')

@section('title', 'Tambah Arsip Akte Cerai Baru')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Breadcrumb & Title -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('arsip.index') }}" class="hover:text-emerald-700">Daftar Arsip</a>
            <span>&rsaquo;</span>
            <span class="text-slate-800 font-semibold">Tambah Arsip Baru</span>
        </div>
        <a href="{{ route('arsip.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1">
            &larr; Kembali ke Daftar
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-800 to-teal-800 px-6 py-4 text-white">
            <h1 class="text-lg font-bold">Formulir Tambah Arsip Akte Cerai Mandiri</h1>
            <p class="text-xs text-emerald-200 mt-0.5">Pengisian data arsip satu per satu dilengkapi penunjuk lokasi rak fisik dan upload dokumen PDF.</p>
        </div>

        <form action="{{ route('arsip.store') }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf

            <!-- Section 1: Identitas Dokumen -->
            <div>
                <h3 class="text-xs font-bold text-emerald-800 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    1. Identitas Akte Cerai &amp; Perkara
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Akte Cerai <span class="text-rose-500">*</span></label>
                        <input type="text" name="nomor_akta_cerai" value="{{ old('nomor_akta_cerai') }}" required placeholder="Contoh: 0812/AC/2024/PA.Sbr"
                            class="block w-full font-mono text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Perkara <span class="text-rose-500">*</span></label>
                        <input type="text" name="nomor_perkara" value="{{ old('nomor_perkara') }}" required placeholder="Contoh: 1425/Pdt.G/2024/PA.Sbr"
                            class="block w-full font-mono text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Perkara <span class="text-rose-500">*</span></label>
                        <select name="jenis_perkara" required class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="Cerai Gugat" {{ old('jenis_perkara') === 'Cerai Gugat' ? 'selected' : '' }}>Cerai Gugat</option>
                            <option value="Cerai Talak" {{ old('jenis_perkara') === 'Cerai Talak' ? 'selected' : '' }}>Cerai Talak</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Perkara <span class="text-rose-500">*</span></label>
                        <input type="number" name="tahun_perkara" value="{{ old('tahun_perkara', date('Y')) }}" required min="1970" max="2100"
                            class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Putusan</label>
                        <input type="date" name="tanggal_putusan" value="{{ old('tanggal_putusan') }}"
                            class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Akte Cerai</label>
                        <input type="date" name="tanggal_akta_cerai" value="{{ old('tanggal_akta_cerai') }}"
                            class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>
            </div>

            <!-- Section 2: Pihak Berperkara -->
            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-xs font-bold text-emerald-800 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    2. Pihak Pemilik Akte (Suami &amp; Istri)
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <!-- Suami -->
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                        <span class="text-xs font-bold text-slate-800">Identitas Suami</span>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nama Lengkap Suami <span class="text-rose-500">*</span></label>
                            <input type="text" name="nama_suami" value="{{ old('nama_suami') }}" required placeholder="Nama suami..."
                                class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-lg bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">NIK Suami (16 Digit)</label>
                            <input type="text" name="nik_suami" value="{{ old('nik_suami') }}" maxlength="16" placeholder="NIK suami..."
                                class="block w-full font-mono text-xs px-3 py-2 border border-slate-300 rounded-lg bg-white">
                        </div>
                    </div>

                    <!-- Istri -->
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                        <span class="text-xs font-bold text-slate-800">Identitas Istri</span>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nama Lengkap Istri <span class="text-rose-500">*</span></label>
                            <input type="text" name="nama_istri" value="{{ old('nama_istri') }}" required placeholder="Nama istri..."
                                class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-lg bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">NIK Istri (16 Digit)</label>
                            <input type="text" name="nik_istri" value="{{ old('nik_istri') }}" maxlength="16" placeholder="NIK istri..."
                                class="block w-full font-mono text-xs px-3 py-2 border border-slate-300 rounded-lg bg-white">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Section 3: Lokasi Rak Fisik & File PDF -->
            <div class="pt-4 border-t border-slate-100">
                <h3 class="text-xs font-bold text-emerald-800 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    3. Penunjuk Lokasi Rak Fisik &amp; Salinan Digital
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor / Nama Rak <span class="text-rose-500">*</span></label>
                        <input type="text" name="lokasi_rak" value="{{ old('lokasi_rak') }}" required placeholder="Contoh: Rak A-02"
                            class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 font-semibold">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Baris / Tingkat Rak</label>
                        <input type="text" name="lokasi_baris" value="{{ old('lokasi_baris') }}" placeholder="Contoh: Baris 3"
                            class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Box / Odner</label>
                        <input type="text" name="lokasi_box" value="{{ old('lokasi_box') }}" placeholder="Contoh: Box 14"
                            class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Unggah Salinan PDF Akte Cerai (Opsional)</label>
                        <input type="file" name="file_akta_pdf" accept="application/pdf"
                            class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-800 hover:file:bg-emerald-100 border border-slate-300 rounded-xl p-1 bg-white">
                        <span class="text-[10px] text-slate-400 block mt-0.5">*Format PDF, maksimal 10MB. Untuk pratinjau instan di loket.</span>
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Kondisi Fisik Berkas</label>
                        <textarea name="catatan_fisik" rows="2" placeholder="Kondisi berkas fisik atau catatan ruang simpan..."
                            class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">{{ old('catatan_fisik') }}</textarea>
                    </div>
                </div>
            </div>

            <!-- Form Actions -->
            <div class="pt-6 border-t border-slate-200 flex items-center justify-end gap-3">
                <a href="{{ route('arsip.index') }}" class="px-4 py-2.5 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md hover:shadow-lg transition flex items-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                    <span>Simpan Data Arsip</span>
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
