<?php

namespace App\Http\Controllers;

use App\Models\ArsipAkte;
use App\Models\PengambilanAkte;
use App\Services\ImageOptimizerService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengambilanController extends Controller
{
    protected ImageOptimizerService $imageOptimizer;

    public function __construct(ImageOptimizerService $imageOptimizer)
    {
        $this->imageOptimizer = $imageOptimizer;
    }

    /**
     * Halaman Menu 4: Formulir Verifikasi & Serah Terima Fisik (Stitch UI)
     */
    public function verifikasiForm($arsip = null)
    {
        $selectedArsip = null;
        if ($arsip) {
            $selectedArsip = is_numeric($arsip) ? ArsipAkte::find($arsip) : $arsip;
        }

        $availableArsip = ArsipAkte::where('status', 'Tersedia')
            ->orderBy('tahun_perkara', 'desc')
            ->orderBy('nomor_akta_cerai', 'asc')
            ->get();

        if (!$selectedArsip && $availableArsip->isNotEmpty()) {
            $selectedArsip = $availableArsip->first();
        }

        return view('pengambilan.verifikasi', compact('selectedArsip', 'availableArsip'));
    }

    /**
     * Store handover / verification record
     */
    public function store(Request $request, ArsipAkte $arsip)
    {
        if ($arsip->status === 'Sudah Diambil') {
            return redirect()->back()->with('error', 'Akte cerai ini telah diambil sebelumnya!');
        }

        $request->validate([
            'nama_pengambil'      => 'required|string|max:150',
            'nik_pengambil'       => ['required', 'string', 'size:16', 'regex:/^[0-9]{16}$/'],
            'hubungan_pengambil'  => 'required|string|max:100',
            'nomor_hp'            => 'nullable|string|max:25',
            'foto_wajah_file'     => 'nullable|file|mimes:jpeg,jpg,png,webp|max:15360',
            'foto_wajah_webcam'   => 'nullable|string',
            'foto_berkas_file'    => 'nullable|file|mimes:jpeg,jpg,png,webp,pdf|max:15360',
            'foto_berkas_webcam'  => 'nullable|string',
            'catatan'             => 'nullable|string',
        ], [
            'nik_pengambil.required' => 'NIK Pengambil wajib diisi.',
            'nik_pengambil.size'     => 'NIK Pengambil harus tepat 16 digit angka.',
            'nik_pengambil.regex'    => 'NIK Pengambil hanya boleh berupa angka 16 digit.',
            'nama_pengambil.required'=> 'Nama Pengambil wajib diisi.',
            'hubungan_pengambil.required' => 'Hubungan pengambil dengan pihak perkara wajib dipilih.',
        ]);

        // Validate that at least one face photo source is provided
        $hasWajahFile = $request->hasFile('foto_wajah_file');
        $hasWajahWebcam = !empty($request->foto_wajah_webcam);

        if (!$hasWajahFile && !$hasWajahWebcam) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['foto_wajah' => 'Foto Wajah Pengambil wajib diambil melalui webcam atau diunggah dari berkas/kamera.']);
        }

        // Validate that supporting document (KTP / Surat Kuasa) is provided
        $hasBerkasFile = $request->hasFile('foto_berkas_file');
        $hasBerkasWebcam = !empty($request->foto_berkas_webcam);

        if (!$hasBerkasFile && !$hasBerkasWebcam) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['foto_berkas' => 'Foto Berkas Pendukung (KTP / Surat Kuasa) wajib diunggah.']);
        }

        try {
            DB::beginTransaction();

            // 1. Process Foto Wajah (optimized and compressed <= 2MB)
            $wajahInput = $hasWajahFile ? $request->file('foto_wajah_file') : $request->foto_wajah_webcam;
            $fotoWajahPath = $this->imageOptimizer->optimizeAndStore($wajahInput, 'pengambilan/wajah');

            // 2. Process Foto Berkas (optimized and compressed <= 2MB)
            $berkasInput = $hasBerkasFile ? $request->file('foto_berkas_file') : $request->foto_berkas_webcam;
            $fotoBerkasPath = $this->imageOptimizer->optimizeAndStore($berkasInput, 'pengambilan/berkas');

            // 3. Create Pengambilan Record
            $pengambilan = PengambilanAkte::create([
                'arsip_akte_id'       => $arsip->id,
                'petugas_id'          => Auth::id(),
                'nama_pengambil'      => $request->nama_pengambil,
                'nik_pengambil'       => $request->nik_pengambil,
                'hubungan_pengambil'  => $request->hubungan_pengambil,
                'nomor_hp'            => $request->nomor_hp,
                'foto_wajah'          => $fotoWajahPath,
                'foto_berkas'         => $fotoBerkasPath,
                'tanggal_pengambilan' => Carbon::now(),
                'catatan'             => $request->catatan,
            ]);

            // 4. Update Arsip status to "Sudah Diambil"
            $arsip->update(['status' => 'Sudah Diambil']);

            DB::commit();

            return redirect()->route('arsip.index')
                ->with('success', "Proses pengambilan Akte Cerai No. {$arsip->nomor_akta_cerai} berhasil diselesaikan dan status telah diubah menjadi 'Sudah Diambil'.")
                ->with('cetak_id', $arsip->id);
        } catch (\Throwable $e) {
            DB::rollBack();
            return redirect()->back()
                ->withInput()
                ->with('error', 'Terjadi kesalahan saat memproses penyerahan: ' . $e->getMessage());
        }
    }

    /**
     * Cetak Tanda Terima / Berita Acara Penyerahan Akte Cerai
     */
    public function cetakTandaTerima(ArsipAkte $arsip)
    {
        $arsip->load('pengambilan.petugas');

        if (!$arsip->pengambilan) {
            return redirect()->route('arsip.index')
                ->with('error', 'Akte cerai ini belum diambil, tanda terima belum tersedia.');
        }

        return view('pengambilan.tanda_terima', compact('arsip'));
    }
}

