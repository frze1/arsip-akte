<?php

namespace App\Http\Controllers;

use App\Exports\ArsipAkteTemplateExport;
use App\Imports\ArsipAkteImport;
use App\Models\ArsipAkte;
use App\Models\PengambilanAkte;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;

class ArsipController extends Controller
{
    public function dashboard(Request $request)
    {
        $stats = [
            'total'         => ArsipAkte::count(),
            'tersedia'      => ArsipAkte::where('status', 'Tersedia')->count(),
            'sudah_diambil' => ArsipAkte::where('status', 'Sudah Diambil')->count(),
            'hari_ini'      => PengambilanAkte::whereDate('tanggal_pengambilan', Carbon::today())->count(),
        ];

        $recentHandover = PengambilanAkte::with('arsip', 'petugas')
            ->latest('tanggal_pengambilan')
            ->take(5)
            ->get();

        $hourlyStats = [
            'pagi'  => PengambilanAkte::whereTime('tanggal_pengambilan', '>=', '08:00:00')->whereTime('tanggal_pengambilan', '<', '10:00:00')->count(),
            'siang' => PengambilanAkte::whereTime('tanggal_pengambilan', '>=', '10:00:00')->whereTime('tanggal_pengambilan', '<', '12:00:00')->count(),
            'sore'  => PengambilanAkte::whereTime('tanggal_pengambilan', '>=', '12:00:00')->whereTime('tanggal_pengambilan', '<=', '16:00:00')->count(),
        ];

        return view('dashboard', compact('stats', 'recentHandover', 'hourlyStats'));
    }

    public function detailBerkas($arsip = null)
    {
        $selectedArsip = null;
        if ($arsip) {
            $selectedArsip = is_numeric($arsip) ? ArsipAkte::with('pengambilan.petugas')->find($arsip) : $arsip;
        }

        if (!$selectedArsip) {
            $selectedArsip = ArsipAkte::with('pengambilan.petugas')->latest()->first();
        }

        if (!$selectedArsip) {
            return redirect()->route('arsip.index')->with('error', 'Belum ada data arsip yang terdaftar.');
        }

        $allArsip = ArsipAkte::select('id', 'nomor_akta_cerai', 'nomor_perkara', 'nama_suami', 'nama_istri', 'status')
            ->latest()
            ->take(50)
            ->get();

        return view('arsip.show', [
            'arsip' => $selectedArsip,
            'allArsip' => $allArsip,
        ]);
    }

    public function index(Request $request)
    {
        $query = ArsipAkte::with('pengambilan.petugas');

        // Omni-search keyword
        if ($request->filled('q')) {
            $query->search($request->q);
        }

        // Filter status
        if ($request->filled('status') && in_array($request->status, ['Tersedia', 'Sudah Diambil'])) {
            $query->where('status', $request->status);
        }

        // Filter tahun perkara
        if ($request->filled('tahun')) {
            $query->where('tahun_perkara', $request->tahun);
        }

        // Filter jenis perkara
        if ($request->filled('jenis_perkara')) {
            $query->where('jenis_perkara', $request->jenis_perkara);
        }

        // Sorting
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');
        $allowedSort = ['created_at', 'nomor_perkara', 'nomor_akta_cerai', 'tahun_perkara', 'status'];

        if (in_array($sortBy, $allowedSort)) {
            $query->orderBy($sortBy, $sortOrder === 'asc' ? 'asc' : 'desc');
        } else {
            $query->latest();
        }

        $arsipList = $query->paginate(12)->withQueryString();

        // Real-time metrics
        $stats = [
            'total'         => ArsipAkte::count(),
            'tersedia'      => ArsipAkte::where('status', 'Tersedia')->count(),
            'sudah_diambil' => ArsipAkte::where('status', 'Sudah Diambil')->count(),
            'hari_ini'      => PengambilanAkte::whereDate('tanggal_pengambilan', Carbon::today())->count(),
        ];

        // Available years for dropdown
        $availableYears = ArsipAkte::select('tahun_perkara')
            ->distinct()
            ->orderBy('tahun_perkara', 'desc')
            ->pluck('tahun_perkara');

        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'html' => view('arsip.partials.table', compact('arsipList'))->render(),
                'pagination' => view('arsip.partials.pagination', compact('arsipList'))->render(),
                'stats' => $stats,
            ]);
        }

        return view('arsip.index', compact('arsipList', 'stats', 'availableYears'));
    }

    public function create()
    {
        return view('arsip.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_perkara'       => 'required|string|max:100',
            'nomor_akta_cerai'    => 'required|string|max:100',
            'jenis_perkara'       => 'required|string|in:Cerai Gugat,Cerai Talak',
            'nama_suami'          => 'required|string|max:150',
            'nik_suami'           => ['nullable', 'string', 'size:16', 'regex:/^[0-9]{16}$/'],
            'nama_istri'          => 'required|string|max:150',
            'nik_istri'           => ['nullable', 'string', 'size:16', 'regex:/^[0-9]{16}$/'],
            'tanggal_putusan'     => 'nullable|date',
            'tanggal_akta_cerai'  => 'nullable|date',
            'tahun_perkara'       => 'required|integer|min:1970|max:2100',
            'lokasi_rak'          => 'required|string|max:50',
            'lokasi_baris'        => 'nullable|string|max:50',
            'lokasi_box'          => 'nullable|string|max:50',
            'catatan_fisik'       => 'nullable|string',
            'file_akta_pdf'       => 'nullable|file|mimes:pdf|max:10240', // max 10MB PDF
        ], [
            'nik_suami.size'  => 'NIK Suami harus tepat 16 digit angka.',
            'nik_suami.regex' => 'NIK Suami hanya boleh berisi angka.',
            'nik_istri.size'  => 'NIK Istri harus tepat 16 digit angka.',
            'nik_istri.regex' => 'NIK Istri hanya boleh berisi angka.',
        ]);

        if ($request->hasFile('file_akta_pdf')) {
            $validated['file_akta_pdf'] = $request->file('file_akta_pdf')->store('akta_pdf', 'public');
        }

        $validated['status'] = 'Tersedia';

        $arsip = ArsipAkte::create($validated);

        return redirect()->route('arsip.index')
            ->with('success', "Arsip Akte Cerai No. {$arsip->nomor_akta_cerai} berhasil ditambahkan!");
    }

    public function show(ArsipAkte $arsip)
    {
        $arsip->load('pengambilan.petugas');

        if (request()->ajax() || request()->wantsJson()) {
            return response()->json([
                'success' => true,
                'data' => [
                    'id'                  => $arsip->id,
                    'nomor_perkara'       => $arsip->nomor_perkara,
                    'nomor_akta_cerai'    => $arsip->nomor_akta_cerai,
                    'jenis_perkara'       => $arsip->jenis_perkara,
                    'nama_suami'          => $arsip->nama_suami,
                    'nik_suami'           => $arsip->nik_suami,
                    'nama_istri'          => $arsip->nama_istri,
                    'nik_istri'           => $arsip->nik_istri,
                    'tanggal_putusan'     => $arsip->tanggal_putusan?->format('d/m/Y'),
                    'tanggal_akta_cerai'  => $arsip->tanggal_akta_cerai?->format('d/m/Y'),
                    'tahun_perkara'       => $arsip->tahun_perkara,
                    'lokasi_rak'          => $arsip->lokasi_rak,
                    'lokasi_baris'        => $arsip->lokasi_baris,
                    'lokasi_box'          => $arsip->lokasi_box,
                    'lokasi_lengkap'      => $arsip->lokasi_lengkap,
                    'catatan_fisik'       => $arsip->catatan_fisik,
                    'has_pdf'             => !empty($arsip->file_akta_pdf),
                    'pdf_url'             => $arsip->file_akta_pdf ? route('arsip.preview-pdf', $arsip->id) : null,
                    'status'              => $arsip->status,
                    'pengambilan'         => $arsip->pengambilan ? [
                        'nama_pengambil'       => $arsip->pengambilan->nama_pengambil,
                        'nik_pengambil'        => $arsip->pengambilan->nik_pengambil,
                        'hubungan_pengambil'   => $arsip->pengambilan->hubungan_pengambil,
                        'nomor_hp'             => $arsip->pengambilan->nomor_hp,
                        'foto_wajah_url'       => $arsip->pengambilan->foto_wajah_url,
                        'foto_berkas_url'      => $arsip->pengambilan->foto_berkas_url,
                        'tanggal_pengambilan'  => $arsip->pengambilan->tanggal_pengambilan->translatedFormat('l, d F Y - H:i') . ' WIB',
                        'catatan'              => $arsip->pengambilan->catatan,
                        'petugas_nama'         => $arsip->pengambilan->petugas?->name ?? 'Petugas Loket',
                    ] : null,
                ]
            ]);
        }

        return view('arsip.show', compact('arsip'));
    }

    public function edit(ArsipAkte $arsip)
    {
        return view('arsip.edit', compact('arsip'));
    }

    public function update(Request $request, ArsipAkte $arsip)
    {
        $validated = $request->validate([
            'nomor_perkara'       => 'required|string|max:100',
            'nomor_akta_cerai'    => 'required|string|max:100',
            'jenis_perkara'       => 'required|string|in:Cerai Gugat,Cerai Talak',
            'nama_suami'          => 'required|string|max:150',
            'nik_suami'           => ['nullable', 'string', 'size:16', 'regex:/^[0-9]{16}$/'],
            'nama_istri'          => 'required|string|max:150',
            'nik_istri'           => ['nullable', 'string', 'size:16', 'regex:/^[0-9]{16}$/'],
            'tanggal_putusan'     => 'nullable|date',
            'tanggal_akta_cerai'  => 'nullable|date',
            'tahun_perkara'       => 'required|integer|min:1970|max:2100',
            'lokasi_rak'          => 'required|string|max:50',
            'lokasi_baris'        => 'nullable|string|max:50',
            'lokasi_box'          => 'nullable|string|max:50',
            'catatan_fisik'       => 'nullable|string',
            'file_akta_pdf'       => 'nullable|file|mimes:pdf|max:10240',
        ], [
            'nik_suami.size'  => 'NIK Suami harus tepat 16 digit angka.',
            'nik_suami.regex' => 'NIK Suami hanya boleh berisi angka.',
            'nik_istri.size'  => 'NIK Istri harus tepat 16 digit angka.',
            'nik_istri.regex' => 'NIK Istri hanya boleh berisi angka.',
        ]);

        if ($request->hasFile('file_akta_pdf')) {
            // Delete old PDF if exists
            if ($arsip->file_akta_pdf && Storage::disk('public')->exists($arsip->file_akta_pdf)) {
                Storage::disk('public')->delete($arsip->file_akta_pdf);
            }
            $validated['file_akta_pdf'] = $request->file('file_akta_pdf')->store('akta_pdf', 'public');
        }

        $arsip->update($validated);

        return redirect()->route('arsip.index')
            ->with('success', "Data Arsip No. {$arsip->nomor_akta_cerai} berhasil diperbarui.");
    }

    public function destroy(ArsipAkte $arsip)
    {
        // Soft delete related handover record first (keep physical files intact for restore)
        if ($arsip->pengambilan) {
            $arsip->pengambilan->delete();
        }

        $arsip->delete();

        return redirect()->route('arsip.index')
            ->with('success', "Arsip Akte Cerai No. {$arsip->nomor_akta_cerai} dipindahkan ke arsip terhapus dan masih dapat dipulihkan.");
    }

    /**
     * Daftar arsip yang sudah di-soft-delete (tong sampah)
     */
    public function trash()
    {
        $trashedArsip = ArsipAkte::onlyTrashed()
            ->with(['pengambilan' => fn ($query) => $query->withTrashed()])
            ->latest('deleted_at')
            ->paginate(15);

        return view('arsip.trash', compact('trashedArsip'));
    }

    /**
     * Pulihkan data arsip dari soft delete
     */
    public function restore(int $id)
    {
        $arsip = ArsipAkte::onlyTrashed()->findOrFail($id);
        $arsip->restore();

        $pengambilan = $arsip->pengambilan()->withTrashed()->first();
        if ($pengambilan && $pengambilan->trashed()) {
            $pengambilan->restore();
        }

        return redirect()->route('arsip.trash')
            ->with('success', "Arsip Akte Cerai No. {$arsip->nomor_akta_cerai} berhasil dipulihkan.");
    }

    /**
     * Hapus permanen beserta file fisik dari storage
     */
    public function forceDelete(int $id)
    {
        $arsip = ArsipAkte::onlyTrashed()
            ->with(['pengambilan' => fn ($query) => $query->withTrashed()])
            ->findOrFail($id);

        if ($arsip->file_akta_pdf && Storage::disk('public')->exists($arsip->file_akta_pdf)) {
            Storage::disk('public')->delete($arsip->file_akta_pdf);
        }

        $pengambilan = $arsip->pengambilan()->withTrashed()->first();
        if ($pengambilan) {
            if ($pengambilan->foto_wajah && Storage::disk('public')->exists($pengambilan->foto_wajah)) {
                Storage::disk('public')->delete($pengambilan->foto_wajah);
            }
            if ($pengambilan->foto_berkas && Storage::disk('public')->exists($pengambilan->foto_berkas)) {
                Storage::disk('public')->delete($pengambilan->foto_berkas);
            }
            $pengambilan->forceDelete();
        }

        $nomorAkta = $arsip->nomor_akta_cerai;
        $arsip->forceDelete();

        return redirect()->route('arsip.trash')
            ->with('success', "Arsip Akte Cerai No. {$nomorAkta} dan seluruh file fisiknya telah dihapus permanen.");
    }

    /**
     * Preview PDF document inline without triggering browser download
     */
    public function previewPdf(ArsipAkte $arsip)
    {
        if (!$arsip->file_akta_pdf || !Storage::disk('public')->exists($arsip->file_akta_pdf)) {
            abort(404, 'File PDF akte cerai belum tersedia untuk arsip ini.');
        }

        $path = Storage::disk('public')->path($arsip->file_akta_pdf);
        $filename = 'Akte_Cerai_' . str_replace(['/', '\\', ' '], '_', $arsip->nomor_akta_cerai) . '.pdf';

        return response()->file($path, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="' . $filename . '"',
            'Cache-Control' => 'no-cache, private',
        ]);
    }

    /**
     * Bulk import from Excel or CSV
     */
    public function import(Request $request)
    {
        $request->validate([
            'file_excel' => 'required|file|mimes:xlsx,xls,csv|max:20480',
        ]);

        try {
            $import = new ArsipAkteImport();
            Excel::import($import, $request->file('file_excel'));

            $count = $import->getImportedCount();

            return redirect()->route('arsip.index')
                ->with('success', "Impor data berhasil! Sebanyak {$count} baris data arsip telah dimasukkan ke database.");
        } catch (\Throwable $e) {
            return redirect()->back()
                ->with('error', 'Gagal memproses file impor: ' . $e->getMessage());
        }
    }

    /**
     * Download Excel Template
     */
    public function downloadTemplate()
    {
        return Excel::download(new ArsipAkteTemplateExport, 'template_arsip_akta_cerai.xlsx');
    }
}

