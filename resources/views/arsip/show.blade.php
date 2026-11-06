@extends('layouts.app')

@section('title', 'Detail Arsip Akta Cerai - ' . $arsip->nomor_akta_cerai)

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-6 flex justify-center">
    <div class="w-full max-w-4xl flex flex-col gap-6">

        <!-- Breadcrumbs & Quick Back Navigation (Matching Stitch UI) -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-3">
            <a href="{{ route('arsip.index') }}" class="inline-flex items-center gap-1.5 text-secondary hover:text-on-secondary-container transition-colors py-1 px-2 -ml-2 rounded-lg hover:bg-surface-container text-xs font-bold">
                <span class="material-symbols-outlined text-[20px]">arrow_back</span>
                <span>Kembali ke Daftar Pencarian</span>
            </a>
            <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-surface-container-high rounded-full self-start sm:self-auto text-xs text-on-surface-variant">
                <span class="material-symbols-outlined text-[16px] text-tertiary">inventory_2</span>
                <span class="uppercase tracking-wider font-semibold text-[10px]">Buku Register Meja III • Arsip Fisik</span>
            </div>
        </div>

        @if(isset($allArsip) && $allArsip->isNotEmpty())
            <!-- Quick Dossier Switcher Toolbar -->
            <div class="p-3 bg-surface-container rounded-xl flex flex-col sm:flex-row sm:items-center justify-between gap-3 text-xs border border-outline-variant/30">
                <span class="font-bold text-on-surface flex items-center gap-1.5">
                    <span class="material-symbols-outlined text-secondary text-[18px]">folder_open</span>
                    Pilih Berkas Perkara untuk Ditampilkan:
                </span>
                <select onchange="window.location.href='/detail-berkas/' + this.value" class="bg-surface-container-lowest font-semibold text-on-surface py-2 px-3 rounded-lg border border-outline-variant text-xs focus:ring-2 focus:ring-secondary/40">
                    @foreach ($allArsip as $item)
                        <option value="{{ $item->id }}" {{ $arsip->id == $item->id ? 'selected' : '' }}>
                            {{ $item->nomor_akta_cerai }} - {{ $item->nomor_perkara }} ({{ $item->nama_suami }} / {{ $item->nama_istri }}) - [{{ $item->status }}]
                        </option>
                    @endforeach
                </select>
            </div>
        @endif

        <!-- Header Banner / Case Identity Hero (Matching Stitch UI) -->
        <div class="relative overflow-hidden rounded-2xl bg-secondary text-on-secondary p-6 sm:p-8 shadow-md">
            <div class="absolute right-6 top-6 opacity-10 pointer-events-none hidden md:block">
                <span class="material-symbols-outlined text-[120px]">gavel</span>
            </div>

            <div class="relative z-10 flex flex-col gap-4">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="text-[10px] bg-secondary-fixed text-on-secondary-fixed font-bold px-2.5 py-0.5 rounded-full uppercase tracking-wider">
                        {{ $arsip->jenis_perkara }}
                    </span>
                    <span class="text-xs text-secondary-fixed flex items-center gap-1 font-medium">
                        <span class="w-1.5 h-1.5 rounded-full bg-surface-bright"></span> Terverifikasi Resmi PA Sumber
                    </span>
                </div>

                <div class="flex flex-col md:flex-row md:items-baseline justify-between gap-4">
                    <div>
                        <p class="text-[11px] text-secondary-fixed/90 uppercase tracking-widest font-semibold">Pengadilan Agama Sumber Kelas IA</p>
                        <h1 class="text-2xl sm:text-3xl font-extrabold text-on-secondary tracking-tight mt-1">Detail Informasi Arsip Berkas Fisik</h1>
                        <div class="flex items-center gap-2 mt-2">
                            <span class="text-xs text-secondary-fixed font-medium">Nomor Perkara:</span>
                            <span class="text-base sm:text-lg font-mono font-bold tracking-wide">{{ $arsip->nomor_perkara }}</span>
                        </div>
                    </div>

                    <!-- Physical Status Badge -->
                    <div class="flex items-center gap-2.5 bg-surface-container-lowest text-on-surface px-4 py-2.5 rounded-xl shadow-xs self-start md:self-end">
                        <div class="w-3 h-3 rounded-full {{ $arsip->status === 'Tersedia' ? 'bg-secondary animate-pulse' : 'bg-primary' }}"></div>
                        <div class="flex flex-col">
                            <span class="text-[10px] text-on-surface-variant leading-none uppercase tracking-wider">Status Dokumen</span>
                            <span class="text-xs font-bold {{ $arsip->status === 'Tersedia' ? 'text-secondary' : 'text-on-surface' }}">
                                {{ $arsip->status === 'Tersedia' ? 'Berkas Fisik Tersedia (Siap Diambil)' : 'Sudah Diserahkan ke Warga' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- KARTU 1: Ringkasan Perkara & Akta (Matching Stitch UI) -->
        <section class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/30 overflow-hidden">
            <div class="bg-surface-container px-6 py-3.5 flex items-center justify-between border-b border-outline-variant/20">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-primary-container flex items-center justify-center text-secondary">
                        <span class="material-symbols-outlined text-[20px]">assignment_turned_in</span>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-on-surface">Ringkasan Perkara &amp; Penerbitan Akta</h2>
                        <p class="text-[11px] text-on-surface-variant">Data register kepaniteraan hukum dan buku register kutipan akta</p>
                    </div>
                </div>
                <span class="text-[10px] bg-surface-container-high text-on-surface-variant px-2.5 py-0.5 rounded-full font-bold">KARTU 01</span>
            </div>

            <div class="p-6 flex flex-col gap-4">
                <!-- Highlighted Serial Number -->
                <div class="bg-primary-container rounded-xl p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3 border border-secondary/20">
                    <div>
                        <span class="text-[10px] text-on-surface-variant uppercase tracking-wider font-semibold">Nomor Seri Akta Cerai Sah</span>
                        <p class="text-lg sm:text-xl font-bold font-mono text-on-surface tracking-tight">{{ $arsip->nomor_akta_cerai }}</p>
                    </div>
                    <div class="inline-flex items-center gap-1.5 px-3 py-1 bg-surface-container-lowest rounded-lg text-secondary text-xs font-bold shadow-xs">
                        <span class="material-symbols-outlined text-[17px]">verified</span>
                        <span>Register PA Sumber Sah</span>
                    </div>
                </div>

                <!-- Attributes Row -->
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-xs">
                    <div class="p-3 bg-surface-container-low rounded-xl">
                        <span class="text-[10px] text-on-surface-variant uppercase tracking-wider block">Jenis Gugatan</span>
                        <strong class="text-on-surface mt-0.5 block">{{ $arsip->jenis_perkara }}</strong>
                    </div>
                    <div class="p-3 bg-surface-container-low rounded-xl">
                        <span class="text-[10px] text-on-surface-variant uppercase tracking-wider block">Tanggal Putusan</span>
                        <strong class="text-on-surface mt-0.5 block">{{ $arsip->tanggal_putusan ? $arsip->tanggal_putusan->translatedFormat('d F Y') : '-' }}</strong>
                    </div>
                    <div class="p-3 bg-surface-container-low rounded-xl">
                        <span class="text-[10px] text-on-surface-variant uppercase tracking-wider block">Tanggal Akta Cerai</span>
                        <strong class="text-on-surface mt-0.5 block">{{ $arsip->tanggal_akta_cerai ? $arsip->tanggal_akta_cerai->translatedFormat('d F Y') : '-' }}</strong>
                    </div>
                </div>
            </div>
        </section>

        <!-- KARTU 2: Identitas Pihak Berperkara (Suami & Istri) -->
        <section class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/30 overflow-hidden">
            <div class="bg-surface-container px-6 py-3.5 flex items-center justify-between border-b border-outline-variant/20">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-primary-container flex items-center justify-center text-secondary">
                        <span class="material-symbols-outlined text-[20px]">group</span>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-on-surface">Pihak Pemilik Akta Cerai</h2>
                        <p class="text-[11px] text-on-surface-variant">Identitas kependudukan para pihak berperkara</p>
                    </div>
                </div>
                <span class="text-[10px] bg-surface-container-high text-on-surface-variant px-2.5 py-0.5 rounded-full font-bold">KARTU 02</span>
            </div>

            <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4 text-xs">
                <!-- Suami -->
                <div class="p-4 bg-surface-container-low rounded-xl space-y-1">
                    <span class="text-[10px] text-on-surface-variant uppercase tracking-wider font-semibold">Pihak Suami (Tergugat / Pemohon)</span>
                    <h4 class="text-sm font-bold text-on-surface">{{ $arsip->nama_suami }}</h4>
                    <p class="text-xs font-mono text-on-surface-variant">NIK: {{ $arsip->nik_suami ?? 'Tidak tercatat' }}</p>
                </div>

                <!-- Istri -->
                <div class="p-4 bg-surface-container-low rounded-xl space-y-1">
                    <span class="text-[10px] text-on-surface-variant uppercase tracking-wider font-semibold">Pihak Istri (Penggugat / Termohon)</span>
                    <h4 class="text-sm font-bold text-on-surface">{{ $arsip->nama_istri }}</h4>
                    <p class="text-xs font-mono text-on-surface-variant">NIK: {{ $arsip->nik_istri ?? 'Tidak tercatat' }}</p>
                </div>
            </div>
        </section>

        <!-- KARTU 3: Penunjuk Lokasi Rak Fisik (High Visibility) -->
        <section class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/30 overflow-hidden">
            <div class="bg-surface-container px-6 py-3.5 flex items-center justify-between border-b border-outline-variant/20">
                <div class="flex items-center gap-2.5">
                    <div class="w-8 h-8 rounded-lg bg-secondary text-on-secondary flex items-center justify-center">
                        <span class="material-symbols-outlined text-[20px]">shelves</span>
                    </div>
                    <div>
                        <h2 class="text-sm font-bold text-on-surface">Penunjuk Lokasi Fisik Blanko Akta</h2>
                        <p class="text-[11px] text-on-surface-variant">Posisi lemari, rak, dan boks arsip Meja III</p>
                    </div>
                </div>
                <span class="text-[10px] bg-surface-container-high text-on-surface-variant px-2.5 py-0.5 rounded-full font-bold">KARTU 03</span>
            </div>

            <div class="p-6">
                <div class="p-4 bg-primary-container rounded-xl border border-secondary/20 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <div class="w-12 h-12 rounded-xl bg-secondary text-on-secondary flex items-center justify-center shrink-0">
                            <span class="material-symbols-outlined text-[28px]">inventory_2</span>
                        </div>
                        <div>
                            <span class="text-[10px] font-bold text-secondary uppercase tracking-wider">Lokasi Rak &amp; Boks Fisik</span>
                            <h3 class="text-lg font-bold text-on-surface font-mono">{{ $arsip->lokasi_lengkap }}</h3>
                        </div>
                    </div>

                    @if($arsip->catatan_fisik)
                        <div class="text-xs text-on-surface-variant bg-surface-container-lowest px-3 py-2 rounded-lg border border-outline-variant/30">
                            <strong>Catatan:</strong> {{ $arsip->catatan_fisik }}
                        </div>
                    @endif
                </div>
            </div>
        </section>

        <!-- Salinan PDF Inline Preview (Jika ada) -->
        @if ($arsip->file_akta_pdf)
            <section class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/30 overflow-hidden">
                <div class="bg-surface-container px-6 py-3 flex items-center justify-between border-b border-outline-variant/20">
                    <div class="flex items-center gap-2 text-xs font-bold text-on-surface">
                        <span class="material-symbols-outlined text-[18px] text-secondary">picture_as_pdf</span>
                        <span>Salinan Digital PDF Akta Cerai</span>
                    </div>
                    <a href="{{ route('arsip.preview-pdf', $arsip->id) }}" target="_blank" class="text-xs font-bold text-secondary hover:underline">
                        Buka Layar Penuh &nearr;
                    </a>
                </div>
                <div class="w-full h-96 bg-surface-container">
                    <iframe src="{{ route('arsip.preview-pdf', $arsip->id) }}" class="w-full h-full border-0"></iframe>
                </div>
            </section>
        @endif

        <!-- KARTU 4: Bukti Verifikasi Penyerahan (Jika sudah diserahkan) -->
        @if ($arsip->pengambilan)
            <section class="bg-surface-container-lowest rounded-2xl shadow-sm border border-secondary/30 overflow-hidden">
                <div class="bg-secondary px-6 py-3.5 text-on-secondary flex items-center justify-between">
                    <div class="flex items-center gap-2.5">
                        <span class="material-symbols-outlined text-[24px]">verified</span>
                        <div>
                            <h3 class="text-sm font-bold text-on-secondary">Dokumentasi &amp; Bukti Verifikasi Serah Terima</h3>
                            <p class="text-[10px] text-secondary-fixed">Disahkan oleh petugas Meja III Pengadilan Agama Sumber</p>
                        </div>
                    </div>
                    <span class="text-xs font-mono font-bold bg-white/15 px-3 py-1 rounded-full">
                        {{ $arsip->pengambilan->tanggal_pengambilan->translatedFormat('d F Y - H:i') }} WIB
                    </span>
                </div>

                <div class="p-6 space-y-4 text-xs">
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <div>
                            <span class="text-on-surface-variant">Nama Penerima Dokumen:</span>
                            <h4 class="text-sm font-bold text-on-surface mt-0.5">{{ $arsip->pengambilan->nama_pengambil }}</h4>
                        </div>
                        <div>
                            <span class="text-on-surface-variant">NIK Penerima (16 Digit):</span>
                            <h4 class="text-sm font-mono font-bold text-on-surface mt-0.5">{{ $arsip->pengambilan->nik_pengambil }}</h4>
                        </div>
                        <div>
                            <span class="text-on-surface-variant">Kapasitas / Hubungan:</span>
                            <p class="font-semibold text-on-surface mt-0.5">{{ $arsip->pengambilan->hubungan_pengambil }}</p>
                        </div>
                        <div>
                            <span class="text-on-surface-variant">Petugas Verifikator:</span>
                            <p class="font-semibold text-on-surface mt-0.5">{{ $arsip->pengambilan->petugas?->name ?? 'Petugas Loket' }}</p>
                        </div>
                    </div>

                    <!-- Foto Wajah & Berkas -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 pt-2">
                        <div>
                            <span class="text-[11px] font-bold text-on-surface block mb-1.5">Foto Wajah Pengambil (Webcam):</span>
                            @if ($arsip->pengambilan->foto_wajah_url)
                                <img src="{{ $arsip->pengambilan->foto_wajah_url }}" class="w-full h-44 object-cover rounded-xl border border-outline-variant shadow-xs">
                            @endif
                        </div>
                        <div>
                            <span class="text-[11px] font-bold text-on-surface block mb-1.5">Foto Berkas / KTP Fisik:</span>
                            @if ($arsip->pengambilan->foto_berkas_url)
                                <img src="{{ $arsip->pengambilan->foto_berkas_url }}" class="w-full h-44 object-cover rounded-xl border border-outline-variant shadow-xs">
                            @else
                                <div class="w-full h-44 bg-surface-container rounded-xl border border-dashed border-outline-variant flex items-center justify-center text-xs text-on-surface-variant">
                                    KTP-el fisik diperiksa langsung oleh petugas
                                </div>
                            @endif
                        </div>
                    </div>

                    <div class="pt-2 flex justify-end">
                        <a href="{{ route('pengambilan.tanda-terima', $arsip->id) }}" target="_blank" class="px-5 py-2.5 bg-secondary hover:bg-secondary/90 text-on-secondary rounded-xl text-xs font-bold shadow transition flex items-center gap-2">
                            <span class="material-symbols-outlined text-[18px]">receipt_long</span>
                            <span>Cetak Berita Acara &amp; Tanda Terima</span>
                        </a>
                    </div>
                </div>
            </section>
        @endif

    </div>
</div>
@endsection
