@extends('layouts.app')

@section('title', 'Ubah Data Arsip - ' . $arsip->nomor_akta_cerai)

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-6 flex justify-center">
    <div class="w-full max-w-4xl flex flex-col gap-6">

        <!-- Breadcrumb & Nav -->
        <div class="flex items-center justify-between">
            <div class="flex items-center gap-2 text-xs text-on-surface-variant">
                <a href="{{ route('arsip.index') }}" class="hover:text-secondary font-medium">Daftar Arsip</a>
                <span>&rsaquo;</span>
                <span class="text-on-surface font-bold">Ubah Data Arsip</span>
            </div>
            <a href="{{ route('arsip.index') }}" class="text-xs font-bold text-secondary hover:underline flex items-center gap-1">
                &larr; Kembali ke Daftar
            </a>
        </div>

        <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/30 overflow-hidden">
            <!-- Header Banner -->
            <div class="bg-secondary px-6 py-4 text-on-secondary flex items-center justify-between">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-wider bg-on-secondary-fixed/30 text-on-secondary px-2 py-0.5 rounded">
                        Perbarui Register
                    </span>
                    <h1 class="text-lg font-bold text-on-secondary mt-1">Ubah Data Arsip: {{ $arsip->nomor_akta_cerai }}</h1>
                </div>
                <span class="text-xs font-bold px-3 py-1 rounded-full {{ $arsip->status === 'Tersedia' ? 'bg-surface-bright text-secondary' : 'bg-primary text-on-primary' }}">
                    {{ $arsip->status }}
                </span>
            </div>

            <form action="{{ route('arsip.update', $arsip->id) }}" method="POST" enctype="multipart/form-data" class="p-6 space-y-6 text-on-surface">
                @csrf
                @method('PUT')

                <!-- Section 1: Identitas Akta Cerai & Perkara -->
                <div>
                    <h3 class="text-xs font-bold text-secondary uppercase tracking-wider mb-3 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-secondary"></span>
                        1. Identitas Akta Cerai &amp; Perkara
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-on-surface mb-1">Nomor Akta Cerai <span class="text-error">*</span></label>
                            <input type="text" name="nomor_akta_cerai" value="{{ old('nomor_akta_cerai', $arsip->nomor_akta_cerai) }}" required
                                class="block w-full font-mono text-xs px-3 py-2.5 border border-outline-variant rounded-xl bg-primary-container text-on-surface font-bold focus:ring-2 focus:ring-secondary/40">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-on-surface mb-1">Nomor Perkara <span class="text-error">*</span></label>
                            <input type="text" name="nomor_perkara" value="{{ old('nomor_perkara', $arsip->nomor_perkara) }}" required
                                class="block w-full font-mono text-xs px-3 py-2.5 border border-outline-variant rounded-xl bg-primary-container text-on-surface font-bold focus:ring-2 focus:ring-secondary/40">
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-on-surface mb-1">Jenis Perkara <span class="text-error">*</span></label>
                            <select name="jenis_perkara" required class="block w-full text-xs px-3 py-2.5 border border-outline-variant rounded-xl bg-surface-container font-semibold text-on-surface focus:ring-2 focus:ring-secondary/40">
                                <option value="Cerai Gugat" {{ old('jenis_perkara', $arsip->jenis_perkara) === 'Cerai Gugat' ? 'selected' : '' }}>Cerai Gugat</option>
                                <option value="Cerai Talak" {{ old('jenis_perkara', $arsip->jenis_perkara) === 'Cerai Talak' ? 'selected' : '' }}>Cerai Talak</option>
                            </select>
                        </div>

                        <div>
                            <label class="block text-xs font-bold text-on-surface mb-1">Tahun Perkara <span class="text-error">*</span></label>
                            <input type="number" name="tahun_perkara" value="{{ old('tahun_perkara', $arsip->tahun_perkara) }}" required min="1970" max="2100"
                                class="block w-full text-xs px-3 py-2.5 border border-outline-variant rounded-xl bg-surface-container text-on-surface font-bold focus:ring-2 focus:ring-secondary/40">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Tanggal Putusan</label>
                            <input type="date" name="tanggal_putusan" value="{{ old('tanggal_putusan', $arsip->tanggal_putusan?->format('Y-m-d')) }}"
                                class="block w-full text-xs px-3 py-2.5 border border-outline-variant rounded-xl bg-surface-container text-on-surface">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Tanggal Akta Cerai</label>
                            <input type="date" name="tanggal_akta_cerai" value="{{ old('tanggal_akta_cerai', $arsip->tanggal_akta_cerai?->format('Y-m-d')) }}"
                                class="block w-full text-xs px-3 py-2.5 border border-outline-variant rounded-xl bg-surface-container text-on-surface">
                        </div>
                    </div>
                </div>

                <!-- Section 2: Pihak Pemilik Akta (Suami & Istri) -->
                <div class="pt-4 border-t border-surface-container">
                    <h3 class="text-xs font-bold text-secondary uppercase tracking-wider mb-3 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-secondary"></span>
                        2. Identitas Para Pihak (Suami &amp; Istri)
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- Suami -->
                        <div class="bg-surface-container-low p-4 rounded-xl border border-outline-variant/30 space-y-3">
                            <span class="text-xs font-bold text-on-surface">Identitas Suami (Tergugat / Pemohon)</span>
                            <div>
                                <label class="block text-[11px] font-bold text-on-surface mb-1">Nama Lengkap Suami <span class="text-error">*</span></label>
                                <input type="text" name="nama_suami" value="{{ old('nama_suami', $arsip->nama_suami) }}" required
                                    class="block w-full text-xs px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-on-surface-variant mb-1">NIK Suami (16 Digit)</label>
                                <input type="text" name="nik_suami" value="{{ old('nik_suami', $arsip->nik_suami) }}" maxlength="16" inputmode="numeric" pattern="[0-9]{16}" title="NIK harus berisi tepat 16 digit angka" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16)"
                                    class="block w-full font-mono text-xs px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest">
                            </div>
                        </div>

                        <!-- Istri -->
                        <div class="bg-surface-container-low p-4 rounded-xl border border-outline-variant/30 space-y-3">
                            <span class="text-xs font-bold text-on-surface">Identitas Istri (Penggugat / Termohon)</span>
                            <div>
                                <label class="block text-[11px] font-bold text-on-surface mb-1">Nama Lengkap Istri <span class="text-error">*</span></label>
                                <input type="text" name="nama_istri" value="{{ old('nama_istri', $arsip->nama_istri) }}" required
                                    class="block w-full text-xs px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest">
                            </div>
                            <div>
                                <label class="block text-[11px] font-semibold text-on-surface-variant mb-1">NIK Istri (16 Digit)</label>
                                <input type="text" name="nik_istri" value="{{ old('nik_istri', $arsip->nik_istri) }}" maxlength="16" inputmode="numeric" pattern="[0-9]{16}" title="NIK harus berisi tepat 16 digit angka" oninput="this.value = this.value.replace(/[^0-9]/g, '').slice(0, 16)"
                                    class="block w-full font-mono text-xs px-3 py-2 border border-outline-variant rounded-lg bg-surface-container-lowest">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Section 3: Posisi Fisik Lemari & Rak Boks -->
                <div class="pt-4 border-t border-surface-container">
                    <h3 class="text-xs font-bold text-secondary uppercase tracking-wider mb-3 flex items-center gap-2">
                        <span class="w-2 h-2 rounded-full bg-secondary"></span>
                        3. Penunjuk Lokasi Fisik Rak Boks &amp; Salinan PDF
                    </h3>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label class="block text-xs font-bold text-on-surface mb-1">Nama / Nomor Rak <span class="text-error">*</span></label>
                            <input type="text" name="lokasi_rak" value="{{ old('lokasi_rak', $arsip->lokasi_rak) }}" required
                                class="block w-full text-xs px-3 py-2.5 border border-outline-variant rounded-xl bg-primary-container font-bold text-on-surface">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Tingkat / Baris Rak</label>
                            <input type="text" name="lokasi_baris" value="{{ old('lokasi_baris', $arsip->lokasi_baris) }}"
                                class="block w-full text-xs px-3 py-2.5 border border-outline-variant rounded-xl bg-surface-container text-on-surface">
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Nomor Box / Ordner</label>
                            <input type="text" name="lokasi_box" value="{{ old('lokasi_box', $arsip->lokasi_box) }}"
                                class="block w-full text-xs px-3 py-2.5 border border-outline-variant rounded-xl bg-surface-container text-on-surface">
                        </div>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 mt-4">
                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Perbarui Salinan PDF Akta Cerai (Opsional)</label>
                            <input type="file" name="file_akta_pdf" accept="application/pdf"
                                class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-primary-container file:text-on-surface hover:file:bg-secondary hover:file:text-on-secondary border border-outline-variant rounded-xl p-1 bg-surface-container-lowest">
                            
                            @if ($arsip->file_akta_pdf)
                                <div class="mt-2 flex items-center gap-2 text-xs text-on-surface bg-primary-container p-2 rounded-lg border border-secondary/20">
                                    <span class="material-symbols-outlined text-[16px] text-secondary">picture_as_pdf</span>
                                    <span>File PDF saat ini ada: </span>
                                    <a href="{{ route('arsip.preview-pdf', $arsip->id) }}" target="_blank" class="font-bold underline text-secondary">Lihat Pratinjau</a>
                                </div>
                            @endif
                        </div>

                        <div>
                            <label class="block text-xs font-semibold text-on-surface mb-1">Catatan Kondisi Berkas Fisik</label>
                            <textarea name="catatan_fisik" rows="2"
                                class="block w-full text-xs px-3 py-2 border border-outline-variant rounded-xl bg-surface-container text-on-surface">{{ old('catatan_fisik', $arsip->catatan_fisik) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="pt-6 border-t border-surface-container flex items-center justify-end gap-3">
                    <a href="{{ route('arsip.index') }}" class="px-4 py-2.5 bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-bold rounded-xl transition">
                        Batal
                    </a>
                    <button type="submit" class="px-6 py-2.5 bg-secondary hover:bg-secondary/90 text-on-secondary text-xs font-bold rounded-xl shadow-md transition flex items-center gap-2 cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">save</span>
                        <span>Simpan Perubahan Data</span>
                    </button>
                </div>

            </form>
        </div>

    </div>
</div>
@endsection
