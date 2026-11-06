@extends('layouts.app')

@section('title', 'Ubah Arsip Akte Cerai')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <!-- Breadcrumb & Title -->
    <div class="flex items-center justify-between">
        <div class="flex items-center gap-2 text-xs text-slate-500">
            <a href="{{ route('arsip.index') }}" class="hover:text-emerald-700">Daftar Arsip</a>
            <span>&rsaquo;</span>
            <span class="text-slate-800 font-semibold">Ubah Arsip</span>
        </div>
        <a href="{{ route('arsip.index') }}" class="text-xs font-semibold text-slate-600 hover:text-slate-900 flex items-center gap-1">
            &larr; Kembali ke Daftar
        </a>
    </div>

    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        <div class="bg-gradient-to-r from-emerald-800 to-teal-800 px-6 py-4 text-white flex items-center justify-between">
            <div>
                <h1 class="text-lg font-bold">Ubah Data Arsip Akte Cerai</h1>
                <p class="text-xs text-emerald-200 mt-0.5">Nomor Akte: {{ $arsip->nomor_akta_cerai }}</p>
            </div>
            <span class="text-xs font-semibold px-2.5 py-1 rounded-full {{ $arsip->status === 'Tersedia' ? 'bg-emerald-500/30 text-emerald-100 border border-emerald-400/40' : 'bg-slate-700 text-slate-200' }}">
                Status: {{ $arsip->status }}
            </span>
        </div>

        <form action="{{ route('arsip.update', $arsip->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6">
            @csrf
            @method('PUT')

            <!-- Section 1: Identitas Dokumen -->
            <div>
                <h3 class="text-xs font-bold text-emerald-800 uppercase tracking-wider mb-3 flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-emerald-600"></span>
                    1. Identitas Akte Cerai &amp; Perkara
                </h3>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Akte Cerai <span class="text-rose-500">*</span></label>
                        <input type="text" name="nomor_akta_cerai" value="{{ old('nomor_akta_cerai', $arsip->nomor_akta_cerai) }}" required
                            class="block w-full font-mono text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Nomor Perkara <span class="text-rose-500">*</span></label>
                        <input type="text" name="nomor_perkara" value="{{ old('nomor_perkara', $arsip->nomor_perkara) }}" required
                            class="block w-full font-mono text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Jenis Perkara <span class="text-rose-500">*</span></label>
                        <select name="jenis_perkara" required class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                            <option value="Cerai Gugat" {{ old('jenis_perkara', $arsip->jenis_perkara) === 'Cerai Gugat' ? 'selected' : '' }}>Cerai Gugat</option>
                            <option value="Cerai Talak" {{ old('jenis_perkara', $arsip->jenis_perkara) === 'Cerai Talak' ? 'selected' : '' }}>Cerai Talak</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Tahun Perkara <span class="text-rose-500">*</span></label>
                        <input type="number" name="tahun_perkara" value="{{ old('tahun_perkara', $arsip->tahun_perkara) }}" required min="1970" max="2100"
                            class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Putusan</label>
                        <input type="date" name="tanggal_putusan" value="{{ old('tanggal_putusan', $arsip->tanggal_putusan?->format('Y-m-d')) }}"
                            class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Tanggal Akte Cerai</label>
                        <input type="date" name="tanggal_akta_cerai" value="{{ old('tanggal_akta_cerai', $arsip->tanggal_akta_cerai?->format('Y-m-d')) }}"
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
                            <input type="text" name="nama_suami" value="{{ old('nama_suami', $arsip->nama_suami) }}" required
                                class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-lg bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">NIK Suami (16 Digit)</label>
                            <input type="text" name="nik_suami" value="{{ old('nik_suami', $arsip->nik_suami) }}" maxlength="16"
                                class="block w-full font-mono text-xs px-3 py-2 border border-slate-300 rounded-lg bg-white">
                        </div>
                    </div>

                    <!-- Istri -->
                    <div class="bg-slate-50 p-4 rounded-xl border border-slate-200 space-y-3">
                        <span class="text-xs font-bold text-slate-800">Identitas Istri</span>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">Nama Lengkap Istri <span class="text-rose-500">*</span></label>
                            <input type="text" name="nama_istri" value="{{ old('nama_istri', $arsip->nama_istri) }}" required
                                class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-lg bg-white">
                        </div>
                        <div>
                            <label class="block text-[11px] font-semibold text-slate-600 mb-1">NIK Istri (16 Digit)</label>
                            <input type="text" name="nik_istri" value="{{ old('nik_istri', $arsip->nik_istri) }}" maxlength="16"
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
                        <input type="text" name="lokasi_rak" value="{{ old('lokasi_rak', $arsip->lokasi_rak) }}" required
                            class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500 font-semibold">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Baris / Tingkat Rak</label>
                        <input type="text" name="lokasi_baris" value="{{ old('lokasi_baris', $arsip->lokasi_baris) }}"
                            class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor Box / Odner</label>
                        <input type="text" name="lokasi_box" value="{{ old('lokasi_box', $arsip->lokasi_box) }}"
                            class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Perbarui Salinan PDF Akte Cerai (Opsional)</label>
                        <input type="file" name="file_akta_pdf" accept="application/pdf"
                            class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-800 hover:file:bg-emerald-100 border border-slate-300 rounded-xl p-1 bg-white">
                        
                        @if ($arsip->file_akta_pdf)
                            <div class="mt-2 flex items-center gap-2 text-xs text-emerald-800 bg-emerald-50 p-2 rounded-lg border border-emerald-200">
                                <svg class="w-4 h-4 text-emerald-700 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                                <span>File PDF saat ini tersimpan: </span>
                                <a href="{{ route('arsip.preview-pdf', $arsip->id) }}" target="_blank" class="font-bold underline text-emerald-900">Lihat Pratinjau</a>
                            </div>
                        @endif
                    </div>

                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Kondisi Fisik Berkas</label>
                        <textarea name="catatan_fisik" rows="2"
                            class="block w-full text-xs px-3 py-2 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">{{ old('catatan_fisik', $arsip->catatan_fisik) }}</textarea>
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
                    <span>Simpan Perubahan</span>
                </button>
            </div>

        </form>
    </div>

</div>
@endsection
