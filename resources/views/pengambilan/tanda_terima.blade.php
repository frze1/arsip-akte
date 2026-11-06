<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tanda Terima Penyerahan Akte Cerai - {{ $arsip->nomor_akta_cerai }}</title>
    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Times+New+Roman&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        @media print {
            .no-print { display: none !important; }
            body { background: white !important; padding: 0 !important; }
            .print-container { box-shadow: none !important; border: none !important; padding: 0 !important; max-width: 100% !important; }
            @page {
                size: A4 portrait;
                margin: 1.5cm;
            }
        }
    </style>
</head>
<body class="bg-slate-100 py-8 px-4 text-slate-900 font-sans antialiased min-h-screen flex flex-col items-center">

    <!-- Action Toolbar (Hidden when printing) -->
    <div class="no-print max-w-3xl w-full mb-6 flex items-center justify-between bg-white p-4 rounded-2xl shadow-sm border border-slate-200">
        <a href="{{ route('arsip.index') }}" class="inline-flex items-center gap-1.5 text-xs font-bold text-slate-700 hover:text-emerald-800">
            &larr; Kembali ke Daftar Arsip
        </a>
        <div class="flex items-center gap-2">
            <button onclick="window.print()" class="px-5 py-2.5 bg-emerald-700 hover:bg-emerald-800 text-white text-xs font-bold rounded-xl shadow transition flex items-center gap-2">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path></svg>
                <span>Cetak Tanda Terima (Print)</span>
            </button>
        </div>
    </div>

    <!-- Printable Official Sheet -->
    <div class="print-container bg-white max-w-3xl w-full p-8 sm:p-12 rounded-2xl shadow-xl border border-slate-200 text-slate-900">
        
        <!-- Kop Surat Resmi Pengadilan Agama Sumber -->
        <div class="border-b-2 border-slate-900 pb-4 mb-6 text-center relative">
            <div class="flex items-center justify-center gap-4">
                <div class="w-16 h-16 shrink-0 flex items-center justify-center">
                    <!-- Mahkamah Agung / Peradilan Agama Emblem SVG -->
                    <svg class="w-14 h-14 text-emerald-800" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 6l3 1m0 0l-3 9a5.002 5.002 0 006.001 0M6 7l3 9M6 7l6-2m6 2l3-1m-3 1l-3 9a5.002 5.002 0 006.001 0M18 7l3 9m-3-9l-6-2m0-2v2m0 16V5m0 16H9m3 0h3" />
                    </svg>
                </div>
                <div>
                    <h2 class="text-xs sm:text-sm font-semibold tracking-wider uppercase text-slate-700">Mahkamah Agung Republik Indonesia</h2>
                    <h1 class="text-base sm:text-lg font-black tracking-wide uppercase text-slate-900 leading-tight">Pengadilan Agama Sumber Kelas 1A</h1>
                    <p class="text-[11px] text-slate-600 mt-0.5">Jl. Sunan Drajat No. 1, Sumber, Kec. Sumber, Kabupaten Cirebon, Jawa Barat 45611</p>
                    <p class="text-[10px] text-slate-500 font-mono">Website: www.pa-sumber.go.id &bull; Telp: (0231) 321156</p>
                </div>
            </div>
            <div class="h-0.5 bg-slate-900 mt-3"></div>
            <div class="h-px bg-slate-900 mt-0.5"></div>
        </div>

        <!-- Judul Berita Acara -->
        <div class="text-center mb-6">
            <h3 class="text-sm sm:text-base font-black uppercase tracking-wider underline">Berita Acara &amp; Tanda Terima Penyerahan Akte Cerai</h3>
            <p class="text-xs font-mono text-slate-600 mt-1">Nomor Registrasi: BA-AC/{{ date('Y') }}/{{ str_pad($arsip->id, 5, '0', STR_PAD_LEFT) }}</p>
        </div>

        <!-- Paragraf Pembuka -->
        <p class="text-xs text-justify leading-relaxed mb-4">
            Pada hari ini, <strong class="capitalize">{{ $arsip->pengambilan?->tanggal_pengambilan->translatedFormat('l') }}</strong>, tanggal <strong>{{ $arsip->pengambilan?->tanggal_pengambilan->translatedFormat('d F Y') }}</strong> pukul <strong>{{ $arsip->pengambilan?->tanggal_pengambilan->format('H:i') }} WIB</strong>, telah diserahkan 1 (satu) bundle dokumen fisik Akte Cerai asli dari Meja Loket Arsip Pengadilan Agama Sumber Kelas 1A dengan rincian data sebagai berikut:
        </p>

        <!-- Tabel Rincian Akte Cerai -->
        <div class="border border-slate-300 rounded-lg overflow-hidden mb-5 text-xs">
            <div class="bg-slate-100 px-3 py-1.5 font-bold border-b border-slate-300 uppercase text-[11px] text-slate-700">
                I. Rincian Dokumen Akte Cerai Fisik
            </div>
            <table class="w-full">
                <tr class="border-b border-slate-200">
                    <td class="w-1/3 p-2 bg-slate-50 font-semibold text-slate-600">Nomor Akte Cerai</td>
                    <td class="p-2 font-mono font-bold text-slate-900">{{ $arsip->nomor_akta_cerai }}</td>
                </tr>
                <tr class="border-b border-slate-200">
                    <td class="p-2 bg-slate-50 font-semibold text-slate-600">Nomor Perkara</td>
                    <td class="p-2 font-mono font-bold text-slate-900">{{ $arsip->nomor_perkara }}</td>
                </tr>
                <tr class="border-b border-slate-200">
                    <td class="p-2 bg-slate-50 font-semibold text-slate-600">Jenis Perkara</td>
                    <td class="p-2">{{ $arsip->jenis_perkara }} (Tahun {{ $arsip->tahun_perkara }})</td>
                </tr>
                <tr class="border-b border-slate-200">
                    <td class="p-2 bg-slate-50 font-semibold text-slate-600">Pihak Suami (Tergugat / Pemohon)</td>
                    <td class="p-2 font-semibold">{{ $arsip->nama_suami }} <span class="font-normal text-slate-500 font-mono">(NIK: {{ $arsip->nik_suami ?? '-' }})</span></td>
                </tr>
                <tr class="border-b border-slate-200">
                    <td class="p-2 bg-slate-50 font-semibold text-slate-600">Pihak Istri (Penggugat / Termohon)</td>
                    <td class="p-2 font-semibold">{{ $arsip->nama_istri }} <span class="font-normal text-slate-500 font-mono">(NIK: {{ $arsip->nik_istri ?? '-' }})</span></td>
                </tr>
                <tr>
                    <td class="p-2 bg-slate-50 font-semibold text-slate-600">Penunjuk Lokasi Rak Arsip</td>
                    <td class="p-2 font-bold text-emerald-900">{{ $arsip->lokasi_lengkap }}</td>
                </tr>
            </table>
        </div>

        <!-- Tabel Rincian Penerima / Pengambil -->
        <div class="border border-slate-300 rounded-lg overflow-hidden mb-5 text-xs">
            <div class="bg-slate-100 px-3 py-1.5 font-bold border-b border-slate-300 uppercase text-[11px] text-slate-700">
                II. Identitas Warga / Penerima Dokumen
            </div>
            <table class="w-full">
                <tr class="border-b border-slate-200">
                    <td class="w-1/3 p-2 bg-slate-50 font-semibold text-slate-600">Nama Lengkap Pengambil</td>
                    <td class="p-2 font-bold text-slate-900 text-sm">{{ $arsip->pengambilan?->nama_pengambil ?? '-' }}</td>
                </tr>
                <tr class="border-b border-slate-200">
                    <td class="p-2 bg-slate-50 font-semibold text-slate-600">NIK (Nomor Induk Kependudukan)</td>
                    <td class="p-2 font-mono font-bold text-slate-900 tracking-wider">{{ $arsip->pengambilan?->nik_pengambil ?? '-' }}</td>
                </tr>
                <tr class="border-b border-slate-200">
                    <td class="p-2 bg-slate-50 font-semibold text-slate-600">Hubungan dengan Pihak Perkara</td>
                    <td class="p-2 font-semibold">{{ $arsip->pengambilan?->hubungan_pengambil ?? '-' }}</td>
                </tr>
                <tr class="border-b border-slate-200">
                    <td class="p-2 bg-slate-50 font-semibold text-slate-600">Nomor Kontak / WhatsApp</td>
                    <td class="p-2 font-mono">{{ $arsip->pengambilan?->nomor_hp ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="p-2 bg-slate-50 font-semibold text-slate-600">Catatan Petugas</td>
                    <td class="p-2 italic text-slate-600">{{ $arsip->pengambilan?->catatan ?? 'Penyerahan langsung kepada pihak yang berhak.' }}</td>
                </tr>
            </table>
        </div>

        <!-- Lampiran Foto Verifikasi Wajah & Berkas -->
        <div class="border border-slate-300 rounded-lg p-3 mb-6 text-xs">
            <div class="font-bold text-[11px] text-slate-700 uppercase mb-2">
                III. Dokumentasi Bukti Fisik Verifikasi di Loket
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="text-center">
                    <div class="w-full h-36 border border-slate-300 rounded-lg overflow-hidden bg-slate-50 flex items-center justify-center">
                        @if ($arsip->pengambilan?->foto_wajah_url)
                            <img src="{{ $arsip->pengambilan->foto_wajah_url }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-[10px] text-slate-400">Foto Wajah Tidak Tersedia</span>
                        @endif
                    </div>
                    <span class="text-[10px] font-semibold text-slate-600 block mt-1">Dokumentasi Wajah Pengambil</span>
                </div>

                <div class="text-center">
                    <div class="w-full h-36 border border-slate-300 rounded-lg overflow-hidden bg-slate-50 flex items-center justify-center">
                        @if ($arsip->pengambilan?->foto_berkas_url)
                            <img src="{{ $arsip->pengambilan->foto_berkas_url }}" class="w-full h-full object-cover">
                        @else
                            <span class="text-[10px] text-slate-400">Bukti Fisik KTP/Kuasa Asli Diperiksa Langsung</span>
                        @endif
                    </div>
                    <span class="text-[10px] font-semibold text-slate-600 block mt-1">Dokumentasi Berkas Identitas (KTP/Kuasa)</span>
                </div>
            </div>
        </div>

        <!-- Kolom Tanda Tangan -->
        <div class="grid grid-cols-2 gap-8 text-xs text-center pt-2">
            <div>
                <p class="text-slate-600">Penerima Dokumen Akte,</p>
                <div class="h-20 flex items-end justify-center">
                    <p class="font-bold text-slate-900 border-b border-slate-900 pb-1 min-w-[180px]">
                        {{ $arsip->pengambilan?->nama_pengambil }}
                    </p>
                </div>
                <p class="text-[10px] text-slate-500 mt-1">NIK: {{ $arsip->pengambilan?->nik_pengambil }}</p>
            </div>

            <div>
                <p class="text-slate-600">Sumber, {{ date('d F Y') }}<br>Petugas Meja Loket Arsip,</p>
                <div class="h-20 flex items-end justify-center">
                    <p class="font-bold text-slate-900 border-b border-slate-900 pb-1 min-w-[180px]">
                        {{ $arsip->pengambilan?->petugas?->name ?? 'Petugas Loket Arsip' }}
                    </p>
                </div>
                <p class="text-[10px] text-slate-500 mt-1">Pengadilan Agama Sumber Kelas 1A</p>
            </div>
        </div>

        <!-- Legal Disclaimer / Watermark -->
        <div class="mt-8 pt-4 border-t border-slate-200 text-center text-[10px] text-slate-400">
            Dicetak secara elektronik melalui Sistem Informasi Pelacakan Akte Cerai (SIP-Akte) Pengadilan Agama Sumber &bull; Timestamp: {{ date('d/m/Y H:i:s') }} WIB
        </div>

    </div>

</body>
</html>

