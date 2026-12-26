@extends('layouts.app')

@section('title', 'Arsip Terhapus (Tong Sampah) - Meja III PA Sumber')

@section('content')
<div class="w-full px-4 sm:px-6 lg:px-8 py-6 max-w-7xl mx-auto flex flex-col gap-6">

    <!-- Header -->
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
        <div>
            <div class="flex items-center gap-2 mb-1">
                <span class="px-2.5 py-0.5 rounded-full bg-surface-container-high text-on-surface text-xs font-bold uppercase tracking-wider">
                    Soft Delete • Pemulihan Data
                </span>
            </div>
            <h1 class="text-2xl font-extrabold text-on-surface tracking-tight">
                Daftar Arsip Terhapus
            </h1>
            <p class="text-xs text-on-surface-variant mt-0.5">
                Data yang dihapus masih tersimpan aman beserta dokumen PDF dan foto verifikasinya. Anda dapat memulihkan atau menghapusnya secara permanen.
            </p>
        </div>

        <a href="{{ route('arsip.index') }}" class="inline-flex items-center gap-1.5 px-4 py-2 bg-surface-container hover:bg-surface-container-high text-on-surface rounded-xl text-xs font-bold border border-outline-variant/40 transition shadow-xs self-start sm:self-auto">
            <span class="material-symbols-outlined text-[18px]">arrow_back</span>
            <span>Kembali ke Data Arsip</span>
        </a>
    </div>

    <!-- Table -->
    @if ($trashedArsip->count() > 0)
        <div class="bg-surface-container-lowest rounded-2xl shadow-sm border border-outline-variant/30 overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="bg-surface-container text-[11px] font-bold uppercase tracking-wider text-on-surface-variant border-b border-outline-variant/30">
                            <th class="py-3.5 px-4">No. Akta &amp; Perkara</th>
                            <th class="py-3.5 px-4">Para Pihak</th>
                            <th class="py-3.5 px-4">Status Terakhir</th>
                            <th class="py-3.5 px-4">Waktu Dihapus</th>
                            <th class="py-3.5 px-4 text-right">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-surface-container text-xs">
                        @foreach ($trashedArsip as $arsip)
                            <tr class="hover:bg-surface-container-low/60 transition">
                                <td class="py-3.5 px-4 align-top">
                                    <div class="font-mono font-bold text-on-surface">{{ $arsip->nomor_akta_cerai }}</div>
                                    <div class="font-mono text-[11px] text-on-surface-variant">{{ $arsip->nomor_perkara }}</div>
                                    <span class="inline-block mt-1 px-2 py-0.5 rounded bg-surface-container text-[10px] font-semibold text-on-surface-variant">
                                        {{ $arsip->jenis_perkara }} ({{ $arsip->tahun_perkara }})
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 align-top">
                                    <div class="text-[11px]">
                                        <span class="font-bold text-on-surface-variant">Suami:</span>
                                        <span class="font-semibold text-on-surface">{{ $arsip->nama_suami }}</span>
                                    </div>
                                    <div class="text-[11px] mt-0.5">
                                        <span class="font-bold text-on-surface-variant">Istri:</span>
                                        <span class="font-semibold text-on-surface">{{ $arsip->nama_istri }}</span>
                                    </div>
                                </td>
                                <td class="py-3.5 px-4 align-top">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-[10px] font-bold bg-surface-container-high text-on-surface">
                                        {{ $arsip->status }}
                                    </span>
                                </td>
                                <td class="py-3.5 px-4 align-top text-[11px] text-on-surface-variant font-mono">
                                    {{ $arsip->deleted_at?->format('d/m/Y H:i') }} WIB
                                </td>
                                <td class="py-3.5 px-4 align-top text-right">
                                    <div class="flex items-center justify-end gap-2">
                                        <form action="{{ route('arsip.restore', $arsip->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-secondary hover:bg-secondary/90 text-on-secondary font-bold rounded-lg text-xs shadow-xs transition cursor-pointer">
                                                <span class="material-symbols-outlined text-[16px]">restore_from_trash</span>
                                                <span>Pulihkan</span>
                                            </button>
                                        </form>

                                        <form action="{{ route('arsip.force-delete', $arsip->id) }}" method="POST" class="inline" onsubmit="return confirm('PERINGATAN: Hapus permanen akan menghapus data dan file foto/PDF dari server selamanya. Lanjutkan?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center gap-1 px-3 py-1.5 bg-error-container hover:bg-error text-error hover:text-on-error font-bold rounded-lg text-xs transition cursor-pointer">
                                                <span class="material-symbols-outlined text-[16px]">delete_forever</span>
                                                <span>Hapus Permanen</span>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="mt-2">
            {{ $trashedArsip->links() }}
        </div>
    @else
        <div class="py-16 px-4 text-center bg-surface-container-lowest rounded-2xl border border-outline-variant/30">
            <div class="w-14 h-14 rounded-2xl bg-surface-container text-on-surface-variant flex items-center justify-center mx-auto mb-3">
                <span class="material-symbols-outlined text-[28px]">delete_outline</span>
            </div>
            <h3 class="text-sm font-bold text-on-surface">Tidak Ada Arsip Terhapus</h3>
            <p class="text-xs text-on-surface-variant mt-1">
                Saat ini tidak ada data arsip di tong sampah.
            </p>
        </div>
    @endif

</div>
@endsection
