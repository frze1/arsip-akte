@extends('layouts.app')

@section('title', 'Pelacakan & Pengambilan Akte Cerai')

@section('content')
<div x-data="arsipApp()" x-init="init()" class="space-y-6">

    <!-- Header Section with PA Sumber Badge & Quick Actions -->
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 bg-white p-5 rounded-2xl shadow-sm border border-slate-200">
        <div>
            <div class="flex items-center gap-2">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800 border border-emerald-200">
                    Loket Pelayanan Akte Cerai
                </span>
                <span class="text-xs text-slate-500">&bull; Wilayah Hukum PA Sumber</span>
            </div>
            <h1 class="text-xl sm:text-2xl font-bold text-slate-900 mt-1">Pelacakan & Verifikasi Arsip Akte Cerai</h1>
            <p class="text-xs sm:text-sm text-slate-500 mt-0.5">Pencarian instan dokumen akte cerai fisik, pratinjau digital, dan verifikasi penyerahan warga.</p>
        </div>

        <div class="flex flex-wrap items-center gap-2.5">
            <a href="{{ route('arsip.template') }}" class="inline-flex items-center gap-1.5 px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 rounded-xl text-xs font-semibold border border-slate-300 transition shadow-sm" title="Unduh Format Excel untuk Impor Massal">
                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                <span>Unduh Template</span>
            </a>

            <button @click="openImportModal = true" class="inline-flex items-center gap-1.5 px-3 py-2 bg-emerald-50 hover:bg-emerald-100 text-emerald-800 rounded-xl text-xs font-semibold border border-emerald-300 transition shadow-sm">
                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                <span>Impor Excel/CSV</span>
            </button>

            <a href="{{ route('arsip.create') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold shadow-md hover:shadow-lg transition">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path></svg>
                <span>+ Tambah Arsip</span>
            </a>
        </div>
    </div>

    <!-- Real-Time Metrics Cards -->
    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Arsip -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Total Arsip</p>
                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-900 mt-1">{{ number_format($stats['total']) }}</h3>
                <span class="text-[11px] text-slate-400">Berkas terdaftar di sistem</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path></svg>
            </div>
        </div>

        <!-- Arsip Tersedia (Ready for Handover) -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-emerald-700 uppercase tracking-wider">Tersedia di Rak</p>
                <h3 class="text-xl sm:text-2xl font-extrabold text-emerald-800 mt-1">{{ number_format($stats['tersedia']) }}</h3>
                <span class="text-[11px] text-emerald-600 font-medium">Siap diserahkan ke warga</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>

        <!-- Sudah Diambil -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-slate-500 uppercase tracking-wider">Sudah Diambil</p>
                <h3 class="text-xl sm:text-2xl font-extrabold text-slate-800 mt-1">{{ number_format($stats['sudah_diambil']) }}</h3>
                <span class="text-[11px] text-slate-400">Verifikasi & foto tersimpan</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-slate-100 text-slate-600 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
            </div>
        </div>

        <!-- Pengambilan Hari Ini -->
        <div class="bg-white p-4 sm:p-5 rounded-2xl shadow-sm border border-slate-200 flex items-center justify-between">
            <div>
                <p class="text-xs font-semibold text-teal-700 uppercase tracking-wider">Diambil Hari Ini</p>
                <h3 class="text-xl sm:text-2xl font-extrabold text-teal-800 mt-1">{{ number_format($stats['hari_ini']) }}</h3>
                <span class="text-[11px] text-teal-600 font-medium">{{ date('d M Y') }}</span>
            </div>
            <div class="w-12 h-12 rounded-xl bg-teal-100 text-teal-800 flex items-center justify-center">
                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
            </div>
        </div>
    </div>

    <!-- Omni-Search & Filter Toolbar -->
    <div class="bg-white p-5 rounded-2xl shadow-sm border border-slate-200 space-y-4">
        <form method="GET" action="{{ route('arsip.index') }}" class="space-y-3">
            <div class="flex flex-col lg:flex-row gap-3">
                <!-- Main Omni-Search Field -->
                <div class="relative flex-1">
                    <div class="absolute inset-y-0 left-0 pl-3.5 flex items-center pointer-events-none text-slate-400">
                        <svg class="w-5 h-5 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                        </svg>
                    </div>
                    <input type="text" name="q" value="{{ request('q') }}" placeholder="Ketik Nama Pemilik Akte, No Perkara, No Akte Cerai, NIK, atau Lokasi Rak..."
                        class="block w-full pl-11 pr-4 py-3 text-sm bg-slate-50 border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500 focus:bg-white transition placeholder-slate-400 font-medium shadow-inner">
                </div>

                <!-- Dropdown Filters -->
                <div class="flex flex-wrap sm:flex-nowrap items-center gap-2.5">
                    <!-- Status Filter -->
                    <select name="status" onchange="this.form.submit()" class="text-xs font-semibold py-3 px-3 bg-slate-50 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">Semua Status</option>
                        <option value="Tersedia" {{ request('status') === 'Tersedia' ? 'selected' : '' }}>Tersedia (Siap Ambil)</option>
                        <option value="Sudah Diambil" {{ request('status') === 'Sudah Diambil' ? 'selected' : '' }}>Sudah Diambil</option>
                    </select>

                    <!-- Tahun Filter -->
                    <select name="tahun" onchange="this.form.submit()" class="text-xs font-semibold py-3 px-3 bg-slate-50 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">Semua Tahun</option>
                        @foreach ($availableYears as $yr)
                            <option value="{{ $yr }}" {{ request('tahun') == $yr ? 'selected' : '' }}>Tahun {{ $yr }}</option>
                        @endforeach
                    </select>

                    <!-- Jenis Perkara Filter -->
                    <select name="jenis_perkara" onchange="this.form.submit()" class="text-xs font-semibold py-3 px-3 bg-slate-50 border border-slate-300 rounded-xl focus:ring-emerald-500 focus:border-emerald-500">
                        <option value="">Semua Jenis Perkara</option>
                        <option value="Cerai Gugat" {{ request('jenis_perkara') === 'Cerai Gugat' ? 'selected' : '' }}>Cerai Gugat</option>
                        <option value="Cerai Talak" {{ request('jenis_perkara') === 'Cerai Talak' ? 'selected' : '' }}>Cerai Talak</option>
                    </select>

                    <!-- Submit / Search Button -->
                    <button type="submit" class="px-5 py-3 bg-emerald-700 hover:bg-emerald-800 text-white rounded-xl text-xs font-bold transition shadow-sm flex items-center gap-1.5 shrink-0">
                        <span>Cari</span>
                    </button>

                    @if(request()->anyFilled(['q', 'status', 'tahun', 'jenis_perkara']))
                        <a href="{{ route('arsip.index') }}" class="px-3 py-3 bg-rose-50 hover:bg-rose-100 text-rose-700 rounded-xl text-xs font-semibold border border-rose-200 transition shrink-0" title="Reset Pencarian">
                            Reset
                        </a>
                    @endif
                </div>
            </div>
        </form>
    </div>

    <!-- Data Table Card -->
    <div class="bg-white rounded-2xl shadow-sm border border-slate-200 overflow-hidden">
        
        <div class="p-4 sm:px-6 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-2 bg-slate-50/50">
            <div>
                <h2 class="text-sm font-bold text-slate-800">Hasil Pencarian Arsip</h2>
                <p class="text-xs text-slate-500">Menampilkan {{ $arsipList->firstItem() ?? 0 }} - {{ $arsipList->lastItem() ?? 0 }} dari total {{ $arsipList->total() }} data</p>
            </div>
            
            <div class="flex items-center gap-2 text-xs text-slate-500">
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-emerald-500"></span>
                <span>Tersedia</span>
                <span class="inline-block w-2.5 h-2.5 rounded-full bg-slate-400 ml-2"></span>
                <span>Sudah Diambil</span>
            </div>
        </div>

        @if ($arsipList->count() > 0)
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-slate-200 bg-slate-100/70 text-[11px] font-bold text-slate-600 uppercase tracking-wider">
                            <th class="py-3 px-4">Identitas Dokumen</th>
                            <th class="py-3 px-4">Pihak Pemilik Akte</th>
                            <th class="py-3 px-4">Lokasi Rak Fisik</th>
                            <th class="py-3 px-4">Status & PDF</th>
                            <th class="py-3 px-4 text-right">Tindakan Petugas</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-xs">
                        @foreach ($arsipList as $arsip)
                            <tr class="hover:bg-slate-50/80 transition group">
                                <!-- Identitas Dokumen -->
                                <td class="py-3.5 px-4 align-top">
                                    <div class="flex items-center gap-2">
                                        <span class="font-mono font-bold text-slate-900 text-sm">{{ $arsip->nomor_akta_cerai }}</span>
                                    </div>
                                    <div class="text-[11px] text-slate-500 font-mono mt-0.5">
                                        No. Perkara: <span class="text-slate-700 font-semibold">{{ $arsip->nomor_perkara }}</span>
                                    </div>
                                    <div class="mt-1 flex items-center gap-1.5">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-[10px] font-semibold {{ $arsip->jenis_perkara === 'Cerai Gugat' ? 'bg-indigo-50 text-indigo-700 border border-indigo-200' : 'bg-amber-50 text-amber-800 border border-amber-200' }}">
                                            {{ $arsip->jenis_perkara }}
                                        </span>
                                        <span class="text-[10px] text-slate-400">Tahun {{ $arsip->tahun_perkara }}</span>
                                    </div>
                                </td>

                                <!-- Pihak Pemilik Akte -->
                                <td class="py-3.5 px-4 align-top">
                                    <div class="space-y-1">
                                        <div>
                                            <span class="text-[10px] text-slate-400 uppercase font-semibold">Suami:</span>
                                            <span class="font-bold text-slate-800 ml-1">{{ $arsip->nama_suami }}</span>
                                            @if($arsip->nik_suami)
                                                <span class="text-[10px] font-mono text-slate-500 block">NIK: {{ $arsip->nik_suami }}</span>
                                            @endif
                                        </div>
                                        <div>
                                            <span class="text-[10px] text-slate-400 uppercase font-semibold">Istri:</span>
                                            <span class="font-bold text-slate-800 ml-1">{{ $arsip->nama_istri }}</span>
                                            @if($arsip->nik_istri)
                                                <span class="text-[10px] font-mono text-slate-500 block">NIK: {{ $arsip->nik_istri }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Penunjuk Lokasi Rak Fisik (High Visibility Badge) -->
                                <td class="py-3.5 px-4 align-top">
                                    <div class="inline-flex flex-col gap-1 p-2 bg-amber-50/80 border border-amber-300 rounded-xl shadow-xs">
                                        <div class="flex items-center gap-1.5">
                                            <svg class="w-4 h-4 text-amber-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path></svg>
                                            <span class="text-xs font-extrabold text-amber-950">{{ $arsip->lokasi_rak }}</span>
                                        </div>
                                        <div class="text-[10px] text-amber-800 font-medium flex items-center gap-2">
                                            <span>{{ $arsip->lokasi_baris ?? 'Baris -' }}</span>
                                            <span>&bull;</span>
                                            <span>{{ $arsip->lokasi_box ?? 'Box -' }}</span>
                                        </div>
                                    </div>
                                    @if($arsip->catatan_fisik)
                                        <p class="text-[10px] text-slate-400 mt-1 max-w-[200px] truncate" title="{{ $arsip->catatan_fisik }}">
                                            Ket: {{ $arsip->catatan_fisik }}
                                        </p>
                                    @endif
                                </td>

                                <!-- Status & PDF -->
                                <td class="py-3.5 px-4 align-top">
                                    <div class="space-y-1.5">
                                        @if ($arsip->status === 'Tersedia')
                                            <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[11px] font-bold bg-emerald-100 text-emerald-800 border border-emerald-300">
                                                <span class="w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                                                Tersedia
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[11px] font-bold bg-slate-100 text-slate-700 border border-slate-300">
                                                <svg class="w-3.5 h-3.5 text-slate-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                                Sudah Diambil
                                            </span>
                                            @if($arsip->pengambilan)
                                                <p class="text-[10px] text-slate-500">
                                                    Oleh: <strong class="text-slate-700">{{ $arsip->pengambilan->nama_pengambil }}</strong>
                                                </p>
                                            @endif
                                        @endif

                                        <!-- PDF Preview Button -->
                                        <div>
                                            @if ($arsip->file_akta_pdf)
                                                <button @click="openPdfViewer('{{ route('arsip.preview-pdf', $arsip->id) }}', '{{ $arsip->nomor_akta_cerai }}')"
                                                    class="inline-flex items-center gap-1 text-[11px] font-semibold text-emerald-700 hover:text-emerald-900 bg-emerald-50 hover:bg-emerald-100 px-2 py-0.5 rounded border border-emerald-200 transition">
                                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path></svg>
                                                    Pratinjau PDF
                                                </button>
                                            @else
                                                <span class="text-[10px] text-slate-400 italic">PDF belum ada</span>
                                            @endif
                                        </div>
                                    </div>
                                </td>

                                <!-- Actions -->
                                <td class="py-3.5 px-4 align-top text-right">
                                    <div class="flex items-center justify-end gap-1.5 flex-wrap">
                                        @if ($arsip->status === 'Tersedia')
                                            <!-- Button: Proses Pengambilan (Primary Action) -->
                                            <button @click="openPengambilanModal({{ $arsip->id }}, '{{ addslashes($arsip->nomor_akta_cerai) }}', '{{ addslashes($arsip->nomor_perkara) }}', '{{ addslashes($arsip->nama_suami) }}', '{{ addslashes($arsip->nama_istri) }}', '{{ addslashes($arsip->lokasi_lengkap) }}')"
                                                class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white font-bold rounded-lg text-xs shadow hover:shadow-md transition">
                                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-6 9l2 2 4-4"></path></svg>
                                                <span>Proses Ambil</span>
                                            </button>
                                        @else
                                            <!-- Button: Cetak Tanda Terima / Lihat Bukti -->
                                            <a href="{{ route('pengambilan.tanda-terima', $arsip->id) }}" target="_blank"
                                                class="inline-flex items-center gap-1 px-2.5 py-1.5 bg-slate-100 hover:bg-slate-200 text-slate-800 font-semibold rounded-lg text-xs border border-slate-300 transition" title="Cetak Tanda Terima & Berita Acara">
                                                <svg class="w-3.5 h-3.5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                                <span>Tanda Terima</span>
                                            </a>
                                        @endif

                                        <!-- Detail Button -->
                                        <button @click="showDetail({{ $arsip->id }})" class="p-1.5 text-slate-500 hover:text-emerald-700 hover:bg-slate-100 rounded-lg transition" title="Lihat Detail Lengkap">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                                        </button>

                                        <!-- Edit Button -->
                                        <a href="{{ route('arsip.edit', $arsip->id) }}" class="p-1.5 text-slate-500 hover:text-amber-700 hover:bg-amber-50 rounded-lg transition" title="Edit Data Arsip">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path></svg>
                                        </a>

                                        <!-- Delete Button -->
                                        <form action="{{ route('arsip.destroy', $arsip->id) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data arsip ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="p-1.5 text-slate-400 hover:text-rose-600 hover:bg-rose-50 rounded-lg transition" title="Hapus Arsip">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path></svg>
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
            <div class="p-4 border-t border-slate-200 bg-slate-50">
                {{ $arsipList->links() }}
            </div>
        @else
            <!-- Empty State -->
            <div class="py-16 px-4 text-center">
                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center mx-auto mb-3">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.172 16.172a4 4 0 015.656 0M9 10h.01M15 10h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                </div>
                <h3 class="text-base font-bold text-slate-800">Tidak ada data arsip yang cocok</h3>
                <p class="text-xs text-slate-500 max-w-md mx-auto mt-1">Coba gunakan kata kunci pencarian lain, periksa kembali nomor perkara atau nama pihak perkara.</p>
                @if(request()->anyFilled(['q', 'status', 'tahun', 'jenis_perkara']))
                    <a href="{{ route('arsip.index') }}" class="mt-4 inline-flex items-center px-4 py-2 rounded-xl text-xs font-semibold bg-emerald-700 text-white hover:bg-emerald-800 shadow transition">
                        Reset Semua Filter Pencarian
                    </a>
                @endif
            </div>
        @endif

    </div>

    <!-- ============================================================= -->
    <!-- MODAL 1: PROSES PENGAMBILAN & VERIFIKASI (CAMERA & FORM)     -->
    <!-- ============================================================= -->
    <div x-show="modalPengambilan" x-cloak class="fixed inset-0 z-50 overflow-y-auto" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <!-- Backdrop -->
            <div x-show="modalPengambilan" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0"
                @click="closePengambilanModal()" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs transition-opacity"></div>

            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">&#8203;</span>

            <!-- Modal Content Panel -->
            <div x-show="modalPengambilan" x-transition:enter="ease-out duration-300" x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95" x-transition:leave="ease-in duration-200" x-transition:leave-start="opacity-100 sm:scale-100"
                class="inline-block align-bottom bg-white rounded-2xl text-left overflow-hidden shadow-2xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full border border-slate-200">
                
                <!-- Modal Header -->
                <div class="bg-gradient-to-r from-emerald-800 to-teal-800 px-6 py-4 text-white flex items-center justify-between">
                    <div>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-emerald-200">Formulir Verifikasi Penyerahan</span>
                        <h3 class="text-base font-bold text-white">Proses Pengambilan Akte Cerai</h3>
                    </div>
                    <button @click="closePengambilanModal()" class="text-emerald-200 hover:text-white p-1 rounded-lg hover:bg-white/10 transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <!-- Info Ringkasan Akte -->
                <div class="bg-emerald-50/70 border-b border-emerald-100 px-6 py-3">
                    <div class="grid grid-cols-2 gap-2 text-xs">
                        <div>
                            <span class="text-slate-500">No. Akte Cerai:</span>
                            <span class="font-mono font-bold text-emerald-900 ml-1" x-text="selectedArsip.nomor_akta"></span>
                        </div>
                        <div>
                            <span class="text-slate-500">Lokasi Rak Fisik:</span>
                            <span class="font-bold text-amber-900 ml-1" x-text="selectedArsip.lokasi"></span>
                        </div>
                        <div class="col-span-2 text-[11px] text-slate-600">
                            Pihak Perkara: <strong x-text="selectedArsip.suami"></strong> (Suami) &amp; <strong x-text="selectedArsip.istri"></strong> (Istri)
                        </div>
                    </div>
                </div>

                <!-- Verification Form -->
                <form :action="'/arsip/' + selectedArsip.id + '/ambil'" method="POST" enctype="multipart/form-data" class="p-6 space-y-4">
                    @csrf

                    <!-- Nama Pengambil -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Nama Lengkap Pengambil Dokumen <span class="text-rose-500">*</span>
                        </label>
                        <input type="text" name="nama_pengambil" required placeholder="Contoh: Siti Aminah / Ahmad Fauzi"
                            class="block w-full px-3 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        <!-- NIK Pengambil (16 digit validation) -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                NIK Pengambil (16 Digit) <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" name="nik_pengambil" x-model="nikInput" @input="validateNik()" maxlength="16" required placeholder="3209xxxxxxxxxxxx"
                                class="block w-full font-mono px-3 py-2 text-sm border rounded-xl focus:ring-2 focus:border-emerald-500"
                                :class="nikInput.length === 16 ? 'border-emerald-500 bg-emerald-50/30' : 'border-slate-300'">
                            <div class="flex items-center justify-between text-[10px] mt-1">
                                <span :class="nikInput.length === 16 ? 'text-emerald-700 font-semibold' : 'text-slate-400'">
                                    <span x-text="nikInput.length">0</span> / 16 Digit
                                </span>
                                <span x-show="nikInput.length === 16" class="text-emerald-700 font-bold">✓ Format NIK Valid</span>
                            </div>
                        </div>

                        <!-- Hubungan Pengambil -->
                        <div>
                            <label class="block text-xs font-bold text-slate-700 mb-1">
                                Hubungan dengan Pihak Perkara <span class="text-rose-500">*</span>
                            </label>
                            <select name="hubungan_pengambil" required class="block w-full px-3 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                                <option value="Pihak Berperkara (Suami)">Pihak Berperkara (Suami)</option>
                                <option value="Pihak Berperkara (Istri)">Pihak Berperkara (Istri)</option>
                                <option value="Kuasa Hukum / Advokat">Kuasa Hukum / Advokat</option>
                                <option value="Keluarga Berkuasa Resmi">Keluarga Berkuasa Resmi</option>
                                <option value="Pihak Lain Berdasarkan Putusan">Pihak Lain Berdasarkan Putusan</option>
                            </select>
                        </div>
                    </div>

                    <!-- Nomor HP / WhatsApp Pengambil -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Nomor HP / WhatsApp (Opsional)</label>
                        <input type="tel" name="nomor_hp" placeholder="08xxxxxxxxxx"
                            class="block w-full px-3 py-2 text-sm border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500">
                    </div>

                    <!-- FOTO WAJAH PENGAMBIL (WEBCAM & FILE INTEGRATION) -->
                    <div class="border border-slate-200 rounded-xl p-4 bg-slate-50/60 space-y-3">
                        <div class="flex items-center justify-between">
                            <div>
                                <label class="text-xs font-bold text-slate-800 flex items-center gap-1.5">
                                    <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                                    Foto Wajah Pengambil <span class="text-rose-500">*</span>
                                </label>
                                <p class="text-[11px] text-slate-500">Gunakan Webcam langsung di PC/Laptop atau buka Galeri/Kamera di HP.</p>
                            </div>

                            <!-- Source Toggle Buttons -->
                            <div class="flex items-center gap-1 bg-slate-200 p-0.5 rounded-lg text-[11px]">
                                <button type="button" @click="cameraTab = 'webcam'; startWebcam()" :class="cameraTab === 'webcam' ? 'bg-white font-bold text-emerald-800 shadow-xs' : 'text-slate-600'" class="px-2.5 py-1 rounded-md transition">
                                    Webcam PC
                                </button>
                                <button type="button" @click="cameraTab = 'file'; stopWebcam()" :class="cameraTab === 'file' ? 'bg-white font-bold text-emerald-800 shadow-xs' : 'text-slate-600'" class="px-2.5 py-1 rounded-md transition">
                                    Unggah / Kamera HP
                                </button>
                            </div>
                        </div>

                        <!-- Option A: Webcam Capture Direct -->
                        <div x-show="cameraTab === 'webcam'" class="space-y-2">
                            <!-- Live Webcam Video Box -->
                            <div x-show="!webcamCaptured" class="relative rounded-xl overflow-hidden bg-black aspect-video max-h-56 flex items-center justify-center">
                                <video x-ref="videoElement" autoplay playsinline class="w-full h-full object-cover"></video>
                                <div x-show="!webcamActive" class="absolute inset-0 flex flex-col items-center justify-center bg-slate-900/80 text-white p-4 text-center">
                                    <svg class="w-8 h-8 text-slate-400 mb-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 10l4.553-2.276A1 1 0 0121 8.618v6.764a1 1 0 01-1.447.894L15 14M5 18h8a2 2 0 002-2V8a2 2 0 00-2-2H5a2 2 0 00-2 2v8a2 2 0 002 2z"></path></svg>
                                    <span class="text-xs font-semibold">Webcam belum aktif</span>
                                    <button type="button" @click="startWebcam()" class="mt-2 px-3 py-1 bg-emerald-600 text-white rounded-lg text-xs font-bold hover:bg-emerald-700 transition">
                                        Aktifkan Kamera
                                    </button>
                                </div>
                            </div>

                            <!-- Snap Button -->
                            <div x-show="webcamActive && !webcamCaptured" class="flex justify-center">
                                <button type="button" @click="captureWebcam()" class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white font-bold text-xs rounded-xl shadow flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"></path></svg>
                                    <span>Ambil Jepretan Wajah</span>
                                </button>
                            </div>

                            <!-- Captured Snapshot Preview -->
                            <div x-show="webcamCaptured" class="space-y-2">
                                <div class="relative rounded-xl overflow-hidden bg-slate-900 aspect-video max-h-56 flex items-center justify-center border-2 border-emerald-500">
                                    <img :src="webcamSnapshotData" class="w-full h-full object-cover">
                                    <span class="absolute top-2 right-2 bg-emerald-600 text-white text-[10px] font-bold px-2 py-0.5 rounded-full shadow">
                                        Foto Tersimpan
                                    </span>
                                </div>
                                <div class="flex justify-center">
                                    <button type="button" @click="retakeWebcam()" class="px-3 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-800 text-xs font-semibold rounded-lg flex items-center gap-1.5">
                                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path></svg>
                                        Foto Ulang
                                    </button>
                                </div>
                            </div>

                            <!-- Hidden Canvas & Input for Webcam -->
                            <canvas x-ref="canvasElement" class="hidden"></canvas>
                            <input type="hidden" name="foto_wajah_webcam" :value="webcamSnapshotData">
                        </div>

                        <!-- Option B: File Upload / Mobile Native Camera -->
                        <div x-show="cameraTab === 'file'" class="space-y-2">
                            <input type="file" name="foto_wajah_file" accept="image/*" capture="user"
                                class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-emerald-50 file:text-emerald-800 hover:file:bg-emerald-100 border border-slate-300 rounded-xl p-1 bg-white">
                            <span class="text-[10px] text-slate-400 block">*Format JPEG/PNG. Sistem akan mengompresi otomatis &le; 2MB.</span>
                        </div>
                    </div>

                    <!-- FOTO BERKAS PENDUKUNG (KTP / SURAT KUASA) -->
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">
                            Foto Berkas Pendukung (KTP Pengambil / Surat Kuasa)
                        </label>
                        <input type="file" name="foto_berkas_file" accept="image/*,application/pdf"
                            class="block w-full text-xs text-slate-500 file:mr-3 file:py-2 file:px-3 file:rounded-lg file:border-0 file:text-xs file:font-semibold file:bg-slate-100 file:text-slate-800 hover:file:bg-slate-200 border border-slate-300 rounded-xl p-1 bg-white">
                        <span class="text-[10px] text-slate-400 block mt-0.5">*Unggah scan/foto KTP fisik atau berkas surat kuasa (Format Gambar/PDF, otomatis dikompresi).</span>
                    </div>

                    <!-- Catatan Tambahan -->
                    <div>
                        <label class="block text-xs font-semibold text-slate-700 mb-1">Catatan Verifikasi (Opsional)</label>
                        <textarea name="catatan" rows="2" placeholder="Catatan khusus kondisi berkas fisik atau dokumen kuasa..."
                            class="block w-full px-3 py-2 text-xs border border-slate-300 rounded-xl focus:ring-2 focus:ring-emerald-500 focus:border-emerald-500"></textarea>
                    </div>

                    <!-- Modal Actions -->
                    <div class="pt-4 border-t border-slate-200 flex items-center justify-end gap-3">
                        <button type="button" @click="closePengambilanModal()" class="px-4 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl transition">
                            Batal
                        </button>
                        <button type="submit" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow-md hover:shadow-lg transition flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                            <span>Simpan &amp; Sahkan Penyerahan</span>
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
            <div x-show="modalPdf" @click="modalPdf = false" class="fixed inset-0 bg-slate-900/70 backdrop-blur-xs transition-opacity"></div>

            <div x-show="modalPdf" class="relative bg-white rounded-2xl overflow-hidden shadow-2xl max-w-4xl w-full border border-slate-200 flex flex-col h-[85vh]">
                <!-- Header -->
                <div class="bg-slate-900 text-white px-5 py-3 flex items-center justify-between shrink-0">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5 text-emerald-400" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path></svg>
                        <span class="text-xs font-bold" x-text="'Pratinjau PDF Dokumen: ' + pdfTitle"></span>
                    </div>
                    <div class="flex items-center gap-2">
                        <a :href="pdfUrl" target="_blank" class="text-xs text-slate-300 hover:text-white px-2 py-1 bg-white/10 rounded transition">
                            Buka di Tab Baru
                        </a>
                        <button @click="modalPdf = false" class="text-slate-400 hover:text-white p-1 rounded-lg">
                            &times;
                        </button>
                    </div>
                </div>

                <!-- PDF Embedded View -->
                <div class="flex-1 w-full bg-slate-100">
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
            <div x-show="openImportModal" @click="openImportModal = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

            <div x-show="openImportModal" class="relative bg-white rounded-2xl overflow-hidden shadow-2xl max-w-lg w-full border border-slate-200 text-left p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div class="flex items-center gap-2">
                        <div class="w-9 h-9 rounded-xl bg-emerald-100 text-emerald-800 flex items-center justify-center">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"></path></svg>
                        </div>
                        <div>
                            <h3 class="text-base font-bold text-slate-900">Impor Data Massal Excel/CSV</h3>
                            <p class="text-xs text-slate-500">Migrasi ribuan berkas akte cerai lama secara cepat</p>
                        </div>
                    </div>
                    <button @click="openImportModal = false" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
                </div>

                <div class="bg-amber-50 border border-amber-200 rounded-xl p-3 text-xs text-amber-900">
                    <strong class="font-bold">Panduan Impor:</strong>
                    <ul class="list-disc list-inside mt-1 space-y-0.5 text-[11px] text-amber-800">
                        <li>Gunakan template Excel resmi agar nama kolom sesuai.</li>
                        <li>Format file yang didukung: <code>.xlsx</code>, <code>.xls</code>, atau <code>.csv</code>.</li>
                        <li>Proses impor menggunakan batch insert 500 baris untuk kecepatan optimal.</li>
                    </ul>
                </div>

                <form action="{{ route('arsip.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-bold text-slate-700 mb-1">Pilih File Excel/CSV</label>
                        <input type="file" name="file_excel" accept=".xlsx, .xls, .csv" required
                            class="block w-full text-xs text-slate-500 file:mr-3 file:py-2.5 file:px-4 file:rounded-xl file:border-0 file:text-xs file:font-bold file:bg-emerald-700 file:text-white hover:file:bg-emerald-800 border border-slate-300 rounded-xl p-1 bg-slate-50">
                    </div>

                    <div class="flex items-center justify-between pt-2">
                        <a href="{{ route('arsip.template') }}" class="text-xs font-semibold text-emerald-700 hover:text-emerald-900 flex items-center gap-1">
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path></svg>
                            <span>Unduh Template Format</span>
                        </a>

                        <div class="flex items-center gap-2">
                            <button type="button" @click="openImportModal = false" class="px-3 py-2 bg-slate-100 hover:bg-slate-200 text-slate-700 text-xs font-bold rounded-xl">
                                Batal
                            </button>
                            <button type="submit" class="px-4 py-2 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow">
                                Mulai Impor Data
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- ============================================================= -->
    <!-- MODAL 4: DETAIL ARSIP & RIWAYAT PENYERAHAN                   -->
    <!-- ============================================================= -->
    <div x-show="modalDetail" x-cloak class="fixed inset-0 z-50 overflow-y-auto" role="dialog" aria-modal="true">
        <div class="flex items-center justify-center min-h-screen p-4 text-center sm:p-6">
            <div x-show="modalDetail" @click="modalDetail = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-xs"></div>

            <div x-show="modalDetail" class="relative bg-white rounded-2xl overflow-hidden shadow-2xl max-w-2xl w-full border border-slate-200 text-left p-6 space-y-4">
                <div class="flex items-center justify-between border-b border-slate-100 pb-3">
                    <div>
                        <span class="text-[10px] font-bold text-emerald-700 uppercase tracking-wider">Detail Arsip Fisik</span>
                        <h3 class="text-base font-bold text-slate-900" x-text="detailData.nomor_akta_cerai"></h3>
                    </div>
                    <button @click="modalDetail = false" class="text-slate-400 hover:text-slate-600 text-lg">&times;</button>
                </div>

                <div class="grid grid-cols-2 gap-3 text-xs bg-slate-50 p-3.5 rounded-xl border border-slate-200">
                    <div>
                        <span class="text-slate-400">Nomor Perkara:</span>
                        <p class="font-bold text-slate-800" x-text="detailData.nomor_perkara"></p>
                    </div>
                    <div>
                        <span class="text-slate-400">Jenis Perkara:</span>
                        <p class="font-bold text-slate-800" x-text="detailData.jenis_perkara"></p>
                    </div>
                    <div>
                        <span class="text-slate-400">Nama Suami:</span>
                        <p class="font-bold text-slate-800" x-text="detailData.nama_suami"></p>
                        <span class="text-[10px] font-mono text-slate-500" x-text="'NIK: ' + (detailData.nik_suami || '-')"></span>
                    </div>
                    <div>
                        <span class="text-slate-400">Nama Istri:</span>
                        <p class="font-bold text-slate-800" x-text="detailData.nama_istri"></p>
                        <span class="text-[10px] font-mono text-slate-500" x-text="'NIK: ' + (detailData.nik_istri || '-')"></span>
                    </div>
                    <div class="col-span-2 pt-2 border-t border-slate-200">
                        <span class="text-slate-400">Penunjuk Lokasi Rak:</span>
                        <p class="font-extrabold text-amber-900" x-text="detailData.lokasi_lengkap"></p>
                    </div>
                </div>

                <!-- Info Pengambilan (Jika sudah diambil) -->
                <template x-if="detailData.pengambilan">
                    <div class="border border-emerald-300 bg-emerald-50/60 p-4 rounded-xl space-y-3">
                        <div class="flex items-center justify-between">
                            <span class="text-xs font-bold text-emerald-900 flex items-center gap-1.5">
                                <svg class="w-4 h-4 text-emerald-700" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path></svg>
                                Bukti Verifikasi Penyerahan
                            </span>
                            <span class="text-[10px] text-emerald-700 font-mono" x-text="detailData.pengambilan.tanggal_pengambilan"></span>
                        </div>

                        <div class="grid grid-cols-2 gap-2 text-xs">
                            <div>
                                <span class="text-slate-500">Nama Pengambil:</span>
                                <p class="font-bold text-slate-800" x-text="detailData.pengambilan.nama_pengambil"></p>
                            </div>
                            <div>
                                <span class="text-slate-500">NIK Pengambil:</span>
                                <p class="font-mono font-bold text-slate-800" x-text="detailData.pengambilan.nik_pengambil"></p>
                            </div>
                            <div>
                                <span class="text-slate-500">Hubungan:</span>
                                <p class="text-slate-700" x-text="detailData.pengambilan.hubungan_pengambil"></p>
                            </div>
                            <div>
                                <span class="text-slate-500">Petugas Loket:</span>
                                <p class="text-slate-700 font-semibold" x-text="detailData.pengambilan.petugas_nama"></p>
                            </div>
                        </div>

                        <!-- Foto Wajah & Berkas -->
                        <div class="grid grid-cols-2 gap-3 pt-2">
                            <div>
                                <span class="text-[10px] font-bold text-slate-600 block mb-1">Foto Wajah Pengambil:</span>
                                <template x-if="detailData.pengambilan.foto_wajah_url">
                                    <img :src="detailData.pengambilan.foto_wajah_url" class="w-full h-32 object-cover rounded-lg border border-slate-300 shadow-xs">
                                </template>
                            </div>
                            <div>
                                <span class="text-[10px] font-bold text-slate-600 block mb-1">Foto Berkas / KTP:</span>
                                <template x-if="detailData.pengambilan.foto_berkas_url">
                                    <img :src="detailData.pengambilan.foto_berkas_url" class="w-full h-32 object-cover rounded-lg border border-slate-300 shadow-xs">
                                </template>
                                <template x-if="!detailData.pengambilan.foto_berkas_url">
                                    <div class="w-full h-32 bg-slate-100 rounded-lg border border-dashed border-slate-300 flex items-center justify-center text-[10px] text-slate-400">
                                        Tidak ada berkas fisik
                                    </div>
                                </template>
                            </div>
                        </div>

                        <div class="pt-2 flex justify-end">
                            <a :href="'/arsip/' + detailData.id + '/tanda-terima'" target="_blank" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-emerald-700 hover:bg-emerald-800 text-white rounded-lg text-xs font-bold shadow">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                                <span>Cetak Tanda Terima Resmi</span>
                            </a>
                        </div>
                    </div>
                </template>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script>
function arsipApp() {
    return {
        // Modal States
        modalPengambilan: false,
        modalPdf: false,
        openImportModal: false,
        modalDetail: false,

        // PDF Preview
        pdfUrl: '',
        pdfTitle: '',

        // Selected Arsip for Handover
        selectedArsip: {
            id: null,
            nomor_akta: '',
            nomor_perkara: '',
            suami: '',
            istri: '',
            lokasi: ''
        },

        // Detail Data
        detailData: {},

        // Form fields
        nikInput: '',

        // Webcam States
        cameraTab: 'webcam',
        webcamActive: false,
        webcamCaptured: false,
        webcamSnapshotData: '',
        mediaStream: null,

        init() {
            // Check if there is an auto cetak receipt after submission
            @if(session('cetak_id'))
                window.open("{{ route('pengambilan.tanda-terima', session('cetak_id')) }}", "_blank");
            @endif
        },

        openPdfViewer(url, title) {
            this.pdfUrl = url;
            this.pdfTitle = title;
            this.modalPdf = true;
        },

        openPengambilanModal(id, nomor_akta, nomor_perkara, suami, istri, lokasi) {
            this.selectedArsip = { id, nomor_akta, nomor_perkara, suami, istri, lokasi };
            this.nikInput = '';
            this.webcamCaptured = false;
            this.webcamSnapshotData = '';
            this.cameraTab = 'webcam';
            this.modalPengambilan = true;

            this.$nextTick(() => {
                this.startWebcam();
            });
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
                console.warn('Webcam tidak dapat diakses atau diblokir browser: ', err);
                this.webcamActive = false;
                this.cameraTab = 'file'; // Fallback to file input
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
        },

        async showDetail(id) {
            try {
                const res = await fetch('/arsip/' + id, {
                    headers: { 'Accept': 'application/json' }
                });
                const result = await res.json();
                if (result.success) {
                    this.detailData = result.data;
                    this.modalDetail = true;
                }
            } catch (err) {
                console.error(err);
            }
        }
    };
}
</script>
@endpush
