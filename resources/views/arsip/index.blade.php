@extends('layouts.app')

@section('title', 'Daftar & Pencarian Arsip Akta Cerai - Meja III PA Sumber')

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
                Daftar &amp; Pencarian Arsip Akta Cerai
            </h1>
            <p class="text-xs sm:text-sm text-on-surface-variant mt-0.5">
                Pencarian letak fisik buku register dan boks lemari arsip untuk verifikasi penyerahan dokumen fisik kepada warga
            </p>
        </div>

        <!-- Quick Metrics Counter & Live Vault Status -->
        <div class="flex flex-wrap sm:flex-nowrap items-center gap-3">
            <div class="bg-surface-container-high rounded-xl p-3.5 shadow-sm flex items-center gap-3 min-w-[220px]">
                <div class="w-11 h-11 rounded-lg bg-secondary text-on-secondary flex items-center justify-center shrink-0 shadow-xs">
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

            <div class="bg-surface-container rounded-xl p-3.5 flex items-center gap-3 shadow-sm min-w-[200px]">
                <div class="w-11 h-11 rounded-lg bg-primary-container text-secondary flex items-center justify-center shrink-0">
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
    <div class="flex flex-wrap items-center justify-between gap-3 bg-surface-container-low p-3.5 rounded-xl border border-outline-variant/30">
        <div class="flex items-center gap-2">
            <span class="text-xs font-bold text-on-surface flex items-center gap-1.5">
                <span class="material-symbols-outlined text-[18px] text-secondary">tune</span>
                Menu Pelayanan Arsip:
            </span>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('arsip.trash') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-lg text-xs font-semibold border border-outline-variant/40 transition shadow-xs" title="Lihat Arsip Terhapus">
                <span class="material-symbols-outlined text-[17px] text-on-surface-variant">delete_sweep</span>
                <span>Arsip Terhapus</span>
            </a>

            <a href="{{ route('arsip.template') }}" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-lg text-xs font-semibold border border-outline-variant/40 transition shadow-xs" title="Unduh Format Excel">
                <span class="material-symbols-outlined text-[17px] text-secondary">download</span>
                <span>Format Excel</span>
            </a>

            <button @click="openImportModal = true" class="inline-flex items-center gap-1.5 px-3.5 py-1.5 bg-primary-container hover:bg-secondary hover:text-on-secondary text-on-surface rounded-lg text-xs font-bold transition shadow-xs cursor-pointer">
                <span class="material-symbols-outlined text-[17px]">upload_file</span>
                <span>Impor Data Massal</span>
            </button>

            <a href="{{ route('arsip.create') }}" class="inline-flex items-center gap-1.5 px-4 py-1.5 bg-secondary hover:bg-secondary/90 text-on-secondary rounded-lg text-xs font-bold shadow transition">
                <span class="material-symbols-outlined text-[17px]">add_circle</span>
                <span>+ Tambah Arsip Baru</span>
            </a>
        </div>
    </div>

    <!-- Omni-Search Bar & Filters Container (Stitch Design) -->
    <div class="bg-surface-container-lowest rounded-xl p-4 sm:p-5 shadow-sm border border-outline-variant/30 flex flex-col gap-3">
        <form method="GET" action="{{ route('arsip.index') }}" class="flex flex-col gap-3">
            <!-- Search Input Top Row -->
            <div class="flex flex-col lg:flex-row items-stretch gap-3">
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-outline">
                        <span class="material-symbols-outlined text-[22px]">search</span>
                    </div>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Cari Nama Pihak (Suami/Istri), NIK, Nomor Perkara, Nomor Akta, atau Lokasi Rak..."
                        class="w-full pl-11 pr-4 py-3 rounded-xl bg-primary-container text-on-surface font-medium text-xs sm:text-sm placeholder:text-on-surface-variant/60 focus:outline-none focus:ring-2 focus:ring-secondary/50 shadow-inner">
                </div>

                <div class="flex items-center gap-2 shrink-0">
                    <button type="submit" class="flex items-center justify-center gap-1.5 px-5 py-3 rounded-xl bg-secondary hover:bg-secondary/90 text-on-secondary text-xs font-bold shadow-sm transition cursor-pointer">
                        <span class="material-symbols-outlined text-[18px]">search</span>
                        <span>Cari Berkas</span>
                    </button>

                    @if(request()->anyFilled(['q', 'status', 'tahun', 'jenis_perkara']))
                        <a href="{{ route('arsip.index') }}" class="flex items-center justify-center px-3 py-3 rounded-xl bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-semibold transition" title="Reset Filter">
                            Reset
                        </a>
                    @endif
                </div>
            </div>

            <!-- Filters Multi-Dropdown Row -->
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 pt-1">
                <!-- Status Filter -->
                <div class="flex flex-col gap-1">
                    <label class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Status Pengambilan</label>
                    <select name="status" onchange="this.form.submit()" class="w-full bg-surface-container py-2.5 px-3 rounded-lg text-xs font-semibold text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary/40 border border-outline-variant/30 cursor-pointer">
                        <option value="">Semua Status Arsip</option>
                        <option value="Tersedia" {{ request('status') === 'Tersedia' ? 'selected' : '' }}>Tersedia di Rak (Siap Diambil)</option>
                        <option value="Sudah Diambil" {{ request('status') === 'Sudah Diambil' ? 'selected' : '' }}>Sudah Diambil</option>
                    </select>
                </div>

                <!-- Tahun Filter -->
                <div class="flex flex-col gap-1">
                    <label class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Tahun Perkara</label>
                    <select name="tahun" onchange="this.form.submit()" class="w-full bg-surface-container py-2.5 px-3 rounded-lg text-xs font-semibold text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary/40 border border-outline-variant/30 cursor-pointer">
                        <option value="">Semua Tahun Putus</option>
                        @foreach ($availableYears as $yr)
                            <option value="{{ $yr }}" {{ request('tahun') == $yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                        @endforeach
                    </select>
                </div>

                <!-- Jenis Perkara Filter -->
                <div class="flex flex-col gap-1">
                    <label class="text-[11px] font-bold uppercase tracking-wider text-on-surface-variant">Jenis Perkara</label>
                    <select name="jenis_perkara" onchange="this.form.submit()" class="w-full bg-surface-container py-2.5 px-3 rounded-lg text-xs font-semibold text-on-surface focus:outline-none focus:ring-2 focus:ring-secondary/40 border border-outline-variant/30 cursor-pointer">
                        <option value="">Semua Jenis Perkara</option>
                        <option value="Cerai Gugat" {{ request('jenis_perkara') === 'Cerai Gugat' ? 'selected' : '' }}>Cerai Gugat</option>
                        <option value="Cerai Talak" {{ request('jenis_perkara') === 'Cerai Talak' ? 'selected' : '' }}>Cerai Talak</option>
                    </select>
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
            
            <div class="flex items-center gap-3 text-xs text-on-surface-variant">
                <span class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-secondary animate-pulse"></span>
                    <strong class="text-secondary font-bold">Tersedia</strong>
                </span>
                <span class="flex items-center gap-1.5">
                    <span class="w-2.5 h-2.5 rounded-full bg-primary"></span>
                    <span>Sudah Diserahkan</span>
                </span>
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
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-bold {{ $arsip->jenis_perkara === 'Cerai Gugat' ? 'bg-secondary-fixed text-on-secondary-fixed' : 'bg-tertiary-container text-on-tertiary-container' }}">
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
                                    <div class="inline-flex flex-col gap-1 p-2 bg-primary-container rounded-xl border border-secondary/20 shadow-xs">
                                        <div class="flex items-center gap-1.5">
                                            <span class="material-symbols-outlined text-[17px] text-secondary">inventory_2</span>
                                            <span class="text-xs font-bold text-on-surface">{{ $arsip->lokasi_rak }}</span>
                                        </div>
                                        <div class="text-[10px] text-on-surface-variant font-medium flex items-center gap-1.5">
                                            <span>{{ $arsip->lokasi_baris ?? 'Baris -' }}</span>
                                            <span>&bull;</span>
                                            <span>{{ $arsip->lokasi_box ?? 'Box -' }}</span>
                                        </div>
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
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold bg-surface-container-high text-on-surface">
                                                <span class="material-symbols-outlined text-[14px] text-secondary">check_circle</span>
                                                Sudah Diambil
                                            </span>
                                            @if($arsip->pengambilan)
                                                <p class="text-[10px] text-on-surface-variant">
                                                    Penerima: <strong class="text-on-surface">{{ $arsip->pengambilan->nama_pengambil }}</strong>
                                                </p>
                                            @endif
                                        @endif

                                        <!-- PDF Preview Button -->
                                        <div>
                                            @if ($arsip->file_akta_pdf)
                                                <button @click="openPdfViewer('{{ route('arsip.preview-pdf', $arsip->id) }}', '{{ $arsip->nomor_akta_cerai }}')"
                                                    class="inline-flex items-center gap-1 text-[11px] font-bold text-secondary hover:underline cursor-pointer">
                                                    <span class="material-symbols-outlined text-[15px]">picture_as_pdf</span>
                                                    <span>Pratinjau PDF</span>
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
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-primary-container hover:bg-secondary hover:text-on-secondary text-on-surface font-bold rounded-lg text-xs border border-outline-variant/40 transition shadow-xs">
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
            <div x-show="modalPengambilan" @click="closePengambilanModal()" class="fixed inset-0 z-40 bg-inverse-surface/60 backdrop-blur-xs transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal Panel -->
            <div x-show="modalPengambilan" class="relative z-50 inline-block align-bottom bg-surface-container-lowest rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-outline-variant/40">
                
                <!-- Modal Official Header Bar (Matching Stitch UI) -->
                <div class="bg-secondary px-6 py-4 text-on-secondary flex items-center justify-between">
                    <div>
                        <div class="flex items-center gap-1.5">
                            <span class="text-[10px] font-bold uppercase tracking-wider bg-on-secondary-fixed/30 text-on-secondary px-2 py-0.5 rounded">
                                Tahap Akhir • Serah Terima Fisik
                            </span>
                        </div>
                        <h3 class="text-base font-bold text-on-secondary mt-0.5">Formulir Verifikasi Penyerahan Akta Cerai</h3>
                    </div>
                    <button @click="closePengambilanModal()" class="text-on-secondary hover:bg-white/10 p-1 rounded-lg transition cursor-pointer">
                        <span class="material-symbols-outlined text-[20px]">close</span>
                    </button>
                </div>

                <!-- Archival Physical Storage Summary Banner -->
                <div class="bg-primary-container px-6 py-3 border-b border-outline-variant/30 text-xs">
                    <div class="grid grid-cols-2 gap-2">
                        <div>
                            <span class="text-on-surface-variant">No. Akta Cerai:</span>
                            <span class="font-mono font-bold text-on-surface ml-1" x-text="selectedArsip.nomor_akta"></span>
                        </div>
                        <div>
                            <span class="text-on-surface-variant">Posisi Fisik Blanko:</span>
                            <span class="font-bold text-secondary ml-1" x-text="selectedArsip.lokasi"></span>
                        </div>
                        <div class="col-span-2 text-[11px] text-on-surface-variant">
                            Pihak Perkara: <strong class="text-on-surface" x-text="selectedArsip.suami"></strong> &amp; <strong class="text-on-surface" x-text="selectedArsip.istri"></strong>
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
                    <div class="space-y-2">
                        <label class="text-xs font-bold text-on-surface uppercase tracking-wide flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-secondary"></span>
                            1. Kapasitas Penerima Dokumen <span class="text-error">*</span>
                        </label>
                        <select name="hubungan_pengambil" x-model="hubunganPengambil" @change="syncPengambilByHubungan()" required class="block w-full px-3 py-2.5 text-xs font-semibold border border-outline-variant rounded-xl bg-surface-container focus:ring-2 focus:ring-secondary/40 text-on-surface">
                            <option value="Pihak Berperkara Langsung (Prinsipal - Suami)">Pihak Berperkara Langsung (Prinsipal - Suami)</option>
                            <option value="Pihak Berperkara Langsung (Prinsipal - Istri)">Pihak Berperkara Langsung (Prinsipal - Istri)</option>
                            <option value="Kuasa Hukum / Advokat (Surat Kuasa Khusus)">Kuasa Hukum / Advokat (Surat Kuasa Khusus)</option>
                            <option value="Keluarga Berkuasa Resmi (Surat Kuasa Insidentil)">Keluarga Berkuasa Resmi (Surat Kuasa Insidentil)</option>
                            <option value="Pihak Lain Berdasarkan Penetapan Pengadilan">Pihak Lain Berdasarkan Penetapan Pengadilan</option>
                        </select>
                    </div>

                    <!-- 2. Identitas Lengkap Penerima -->
                    <div class="space-y-3">
                        <label class="text-xs font-bold text-on-surface uppercase tracking-wide flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-secondary"></span>
                            2. Identitas Lengkap Pengambil Dokumen
                        </label>

                        <div>
                            <label class="block text-[11px] font-bold text-on-surface mb-1">
                                Nama Lengkap Pengambil (Sesuai KTP-el) <span class="text-error">*</span>
                            </label>
                            <input type="text" name="nama_pengambil" x-model="namaInput" :readonly="isPrinsipal" required placeholder="Contoh: Siti Aminah / Ahmad Fauzi"
                                class="block w-full px-3 py-2.5 text-xs border border-outline-variant rounded-xl font-semibold focus:ring-2 focus:ring-secondary/40"
                                :class="isPrinsipal ? 'bg-surface-container text-on-surface-variant cursor-not-allowed pointer-events-none select-none' : 'bg-primary-container text-on-surface'">
                            <span x-show="isPrinsipal" class="text-[10px] text-secondary font-medium block mt-1">
                                *Otomatis terisi &amp; dikunci sesuai data arsip pihak perkara.
                            </span>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                            <!-- NIK (16 digit validation) -->
                            <div>
                                <label class="block text-[11px] font-bold text-on-surface mb-1">
                                    NIK Pengambil (16 Digit) <span class="text-error">*</span>
                                </label>
                                <input type="text" name="nik_pengambil" x-model="nikInput" @input="validateNik()" :readonly="isNikLocked" maxlength="16" required placeholder="3209xxxxxxxxxxxx"
                                    class="block w-full font-mono px-3 py-2 text-xs border rounded-xl font-bold focus:ring-2 focus:ring-secondary/40"
                                    :class="[(nikInput.length === 16 ? 'border-secondary' : 'border-outline-variant'), isNikLocked ? 'bg-surface-container text-on-surface-variant cursor-not-allowed pointer-events-none select-none' : 'bg-primary-container text-on-surface']">
                                <div class="flex items-center justify-between text-[10px] mt-1">
                                    <span :class="nikInput.length === 16 ? 'text-secondary font-bold' : 'text-on-surface-variant'">
                                        <span x-text="nikInput.length">0</span> / 16 Digit
                                    </span>
                                    <span x-show="nikInput.length === 16" class="text-secondary font-bold">✓ Format NIK Sesuai</span>
                                </div>
                            </div>

                            <!-- Nomor HP -->
                            <div>
                                <label class="block text-[11px] font-semibold text-on-surface mb-1">Nomor WhatsApp / HP</label>
                                <input type="tel" name="nomor_hp" placeholder="08xxxxxxxxxx"
                                    class="block w-full px-3 py-2 text-xs border border-outline-variant rounded-xl bg-surface-container text-on-surface">
                            </div>
                        </div>
                    </div>

                    <!-- 3. Dokumentasi Wajah Pengambil (Webcam & File) -->
                    <div class="border border-outline-variant/50 rounded-xl p-4 bg-surface-container-low/50 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <label class="text-xs font-bold text-on-surface flex items-center gap-1.5">
                                    <span class="material-symbols-outlined text-secondary text-[18px]">photo_camera</span>
                                    Foto Wajah Penerima Dokumen <span class="text-error">*</span>
                                </label>
                                <p class="text-[10px] text-on-surface-variant">Jepret langsung via Webcam PC atau buka Galeri di Smartphone.</p>
                            </div>

                            <!-- Toggle Source -->
                            <div class="flex items-center gap-1 bg-surface-container p-0.5 rounded-lg text-[10px]">
                                <button type="button" @click="cameraTab = 'webcam'; startWebcam()" :class="cameraTab === 'webcam' ? 'bg-primary-container font-bold text-on-surface shadow-xs' : 'text-on-surface-variant'" class="px-2.5 py-1 rounded-md transition cursor-pointer">
                                    Webcam PC
                                </button>
                                <button type="button" @click="cameraTab = 'file'; stopWebcam()" :class="cameraTab === 'file' ? 'bg-primary-container font-bold text-on-surface shadow-xs' : 'text-on-surface-variant'" class="px-2.5 py-1 rounded-md transition cursor-pointer">
                                    Unggah Berkas / HP
                                </button>
                            </div>
                        </div>

                        <!-- Webcam Stream & Snapshot -->
                        <div x-show="cameraTab === 'webcam'" class="space-y-2">
                            <div x-show="!webcamCaptured" class="relative rounded-xl overflow-hidden bg-black aspect-video max-h-52 flex items-center justify-center">
                                <video x-ref="videoElement" autoplay playsinline class="w-full h-full object-cover"></video>
                                <div x-show="!webcamActive" class="absolute inset-0 flex flex-col items-center justify-center bg-inverse-surface/85 text-on-surface p-4 text-center">
                                    <span class="material-symbols-outlined text-[32px] text-secondary-fixed mb-1">videocam_off</span>
                                    <span class="text-xs font-bold text-surface-bright">Webcam Belum Aktif</span>
                                    <button type="button" @click="startWebcam()" class="mt-2 px-3.5 py-1.5 bg-secondary text-on-secondary rounded-lg text-xs font-bold hover:bg-secondary/90 transition cursor-pointer">
                                        Aktifkan Kamera Webcam
                                    </button>
                                </div>
                            </div>

                            <div x-show="webcamActive && !webcamCaptured" class="flex justify-center">
                                <button type="button" @click="captureWebcam()" class="px-4 py-2 bg-secondary hover:bg-secondary/90 text-on-secondary font-bold text-xs rounded-xl shadow flex items-center gap-2 cursor-pointer">
                                    <span class="material-symbols-outlined text-[18px]">photo_camera</span>
                                    <span>Ambil Foto Wajah</span>
                                </button>
                            </div>

                            <!-- Snapshot Preview -->
                            <div x-show="webcamCaptured" class="space-y-2">
                                <div class="relative rounded-xl overflow-hidden bg-surface-container aspect-video max-h-52 flex items-center justify-center border-2 border-secondary">
                                    <img :src="webcamSnapshotData" class="w-full h-full object-cover">
                                    <span class="absolute top-2 right-2 bg-secondary text-on-secondary text-[10px] font-bold px-2 py-0.5 rounded-full shadow">
                                        Foto Wajah Tersimpan
                                    </span>
                                </div>
                                <div class="flex justify-center">
                                    <button type="button" @click="retakeWebcam()" class="px-3 py-1 bg-surface-container-high hover:bg-surface-container-highest text-on-surface text-xs font-bold rounded-lg flex items-center gap-1.5 cursor-pointer">
                                        <span class="material-symbols-outlined text-[16px]">refresh</span>
                                        <span>Foto Ulang</span>
                                    </button>
                                </div>
                            </div>

                            <canvas x-ref="canvasElement" class="hidden"></canvas>
                            <input type="hidden" name="foto_wajah_webcam" :value="webcamSnapshotData">
                        </div>

                        <!-- File Upload Option -->
                        <div x-show="cameraTab === 'file'" class="space-y-1">
                            <input type="file" name="foto_wajah_file" x-ref="fotoWajahFile" accept="image/*" capture="user"
                                class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-primary-container file:text-on-surface hover:file:bg-secondary hover:file:text-on-secondary border border-outline-variant rounded-xl p-1 bg-surface-container-lowest">
                            <span class="text-[10px] text-on-surface-variant block">*Kompresi otomatis maksimal 2 MB di server.</span>
                        </div>
                    </div>

                    <!-- 4. Foto Berkas Pendukung (KTP / Surat Kuasa) -->
                    <div>
                        <label class="block text-xs font-bold text-on-surface mb-1">
                            Foto Berkas Pendukung (KTP Pengambil / Surat Kuasa) <span class="text-error">*</span>
                        </label>
                        <input type="file" name="foto_berkas_file" x-ref="fotoBerkasFile" accept="image/*,application/pdf" required
                            class="block w-full text-xs text-on-surface-variant file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-bold file:bg-surface-container file:text-on-surface hover:file:bg-surface-container-high border border-outline-variant rounded-xl p-1 bg-surface-container-lowest">
                        <span class="text-[10px] text-on-surface-variant block mt-0.5">*Wajib unggah foto/scan bukti fisik KTP-el atau Surat Kuasa asli.</span>
                    </div>

                    <!-- 5. Catatan -->
                    <div>
                        <label class="block text-xs font-semibold text-on-surface mb-1">Catatan Verifikasi Meja Loket</label>
                        <textarea name="catatan" rows="2" placeholder="Catatan kondisi fisik blanko atau keterangan kuasa..."
                            class="block w-full px-3 py-2 text-xs border border-outline-variant rounded-xl bg-surface-container text-on-surface"></textarea>
                    </div>

                    <!-- Modal Actions -->
                    <div class="pt-4 border-t border-surface-container flex items-center justify-end gap-2.5">
                        <button type="button" @click="closePengambilanModal()" class="px-4 py-2.5 bg-surface-container hover:bg-surface-container-high text-on-surface text-xs font-bold rounded-xl transition cursor-pointer">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 bg-secondary hover:bg-secondary/90 text-on-secondary text-xs font-bold rounded-xl shadow-md transition flex items-center gap-2 cursor-pointer">
                            <span class="material-symbols-outlined text-[18px]">verified</span>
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
