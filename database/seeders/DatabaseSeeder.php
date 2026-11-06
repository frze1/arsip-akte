<?php

namespace Database\Seeders;

use App\Models\ArsipAkte;
use App\Models\PengambilanAkte;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Intervention\Image\Drivers\Gd\Driver;
use Intervention\Image\ImageManager;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Petugas Loket Arsip User
        $petugas = User::updateOrCreate(
            ['email' => 'petugas@pasumber.go.id'],
            [
                'name'     => 'Bambang Hidayat, S.H. (Petugas Loket)',
                'username' => 'petugas',
                'password' => Hash::make('petugas123'),
            ]
        );

        // Ensure directories exist in public disk
        Storage::disk('public')->makeDirectory('akta_pdf');
        Storage::disk('public')->makeDirectory('pengambilan/wajah');
        Storage::disk('public')->makeDirectory('pengambilan/berkas');

        // Create sample valid PDF
        $samplePdfContent = "%PDF-1.4\n1 0 obj\n<< /Type /Catalog /Pages 2 0 R >>\nendobj\n2 0 obj\n<< /Type /Pages /Kids [3 0 R] /Count 1 >>\nendobj\n3 0 obj\n<< /Type /Page /Parent 2 0 R /MediaBox [0 0 612 792] /Contents 4 0 R /Resources << /Font << /F1 5 0 R >> >> >>\nendobj\n4 0 obj\n<< /Length 320 >>\nstream\nBT\n/F1 18 Tf\n50 720 Td\n(PENGADILAN AGAMA SUMBER) Tj\n0 -30 Td\n/F1 14 Tf\n(SALINAN RESMI AKTE CERAI) Tj\n0 -25 Td\n/F1 11 Tf\n(Nomor Akte Cerai : Terdaftar Resmi PA Sumber) Tj\n0 -20 Td\n(Dokumen Asli Tersimpan di Ruang Arsip Perkara) Tj\n0 -25 Td\n(Disahkan oleh Panitera Pengadilan Agama Sumber) Tj\nET\nendstream\nendobj\n5 0 obj\n<< /Type /Font /Subtype /Type1 /BaseFont /Helvetica >>\nendobj\nxref\n0 6\n0000000000 65535 f \n0000000009 00000 n \n0000000058 00000 n \n0000000115 00000 n \n0000000244 00000 n \n0000000630 00000 n \ntrailer\n<< /Size 6 /Root 1 0 R >>\nstartxref\n697\n%%EOF";

        $samplePdfPath = 'akta_pdf/sample_akta_cerai.pdf';
        Storage::disk('public')->put($samplePdfPath, $samplePdfContent);

        // Create placeholder sample images using Intervention Image
        $imgManager = new ImageManager(new Driver());
        $sampleWajah = $imgManager->create(400, 400)->toJpeg(80);
        $sampleWajahPath = 'pengambilan/wajah/sample_wajah.jpg';
        Storage::disk('public')->put($sampleWajahPath, (string) $sampleWajah);

        $sampleBerkas = $imgManager->create(600, 400)->toJpeg(80);
        $sampleBerkasPath = 'pengambilan/berkas/sample_ktp.jpg';
        Storage::disk('public')->put($sampleBerkasPath, (string) $sampleBerkas);

        // 2. Realistic seed data for Pengadilan Agama Sumber
        $dataArsip = [
            [
                'nomor_perkara'      => '1425/Pdt.G/2023/PA.Sbr',
                'nomor_akta_cerai'   => '0812/AC/2023/PA.Sbr',
                'jenis_perkara'      => 'Cerai Gugat',
                'nama_suami'         => 'Ahmad Fauzi',
                'nik_suami'          => '3209121508850001',
                'nama_istri'         => 'Siti Aminah',
                'nik_istri'          => '3209125403880002',
                'tanggal_putusan'    => '2023-08-15',
                'tanggal_akta_cerai' => '2023-09-01',
                'tahun_perkara'      => 2023,
                'lokasi_rak'         => 'Rak A-01',
                'lokasi_baris'       => 'Baris 2',
                'lokasi_box'         => 'Box 12',
                'catatan_fisik'      => 'Kondisi berkas baik, bundle lengkap.',
                'file_akta_pdf'      => $samplePdfPath,
                'status'             => 'Sudah Diambil',
                'pengambilan'        => [
                    'nama_pengambil'     => 'Siti Aminah',
                    'nik_pengambil'      => '3209125403880002',
                    'hubungan_pengambil' => 'Pihak Berperkara (Istri)',
                    'nomor_hp'           => '081234567890',
                    'foto_wajah'         => $sampleWajahPath,
                    'foto_berkas'        => $sampleBerkasPath,
                    'tanggal'            => Carbon::now()->subDays(2),
                    'catatan'            => 'Diambil langsung oleh pemohon, identitas KTP asli terverifikasi.',
                ]
            ],
            [
                'nomor_perkara'      => '1980/Pdt.G/2024/PA.Sbr',
                'nomor_akta_cerai'   => '1102/AC/2024/PA.Sbr',
                'jenis_perkara'      => 'Cerai Talak',
                'nama_suami'         => 'Budi Santoso',
                'nik_suami'          => '3209141005870003',
                'nama_istri'         => 'Dewi Lestari',
                'nik_istri'          => '3209145209890004',
                'tanggal_putusan'    => '2024-02-20',
                'tanggal_akta_cerai' => '2024-03-05',
                'tahun_perkara'      => 2024,
                'lokasi_rak'         => 'Rak B-03',
                'lokasi_baris'       => 'Baris 1',
                'lokasi_box'         => 'Box 04',
                'catatan_fisik'      => 'Tersimpan dalam map biru arsip talak.',
                'file_akta_pdf'      => $samplePdfPath,
                'status'             => 'Tersedia',
            ],
            [
                'nomor_perkara'      => '0514/Pdt.G/2024/PA.Sbr',
                'nomor_akta_cerai'   => '0320/AC/2024/PA.Sbr',
                'jenis_perkara'      => 'Cerai Gugat',
                'nama_suami'         => 'Hendra Wijaya',
                'nik_suami'          => '3209181207860005',
                'nama_istri'         => 'Rina Marlina',
                'nik_istri'          => '3209184511900006',
                'tanggal_putusan'    => '2024-04-12',
                'tanggal_akta_cerai' => '2024-04-28',
                'tahun_perkara'      => 2024,
                'lokasi_rak'         => 'Rak B-01',
                'lokasi_baris'       => 'Baris 3',
                'lokasi_box'         => 'Box 18',
                'catatan_fisik'      => 'Akte cerai asli + salinan putusan tersimpan rapi.',
                'file_akta_pdf'      => $samplePdfPath,
                'status'             => 'Tersedia',
            ],
            [
                'nomor_perkara'      => '2105/Pdt.G/2023/PA.Sbr',
                'nomor_akta_cerai'   => '1340/AC/2023/PA.Sbr',
                'jenis_perkara'      => 'Cerai Gugat',
                'nama_suami'         => 'Dedi Suryadi',
                'nik_suami'          => '3209110403840007',
                'nama_istri'         => 'Nurhayati',
                'nik_istri'          => '3209116308870008',
                'tanggal_putusan'    => '2023-11-10',
                'tanggal_akta_cerai' => '2023-11-25',
                'tahun_perkara'      => 2023,
                'lokasi_rak'         => 'Rak A-04',
                'lokasi_baris'       => 'Baris 2',
                'lokasi_box'         => 'Box 09',
                'catatan_fisik'      => 'Tersimpan di rak A sisi barat.',
                'file_akta_pdf'      => null,
                'status'             => 'Tersedia',
            ],
            [
                'nomor_perkara'      => '0890/Pdt.G/2025/PA.Sbr',
                'nomor_akta_cerai'   => '0544/AC/2025/PA.Sbr',
                'jenis_perkara'      => 'Cerai Talak',
                'nama_suami'         => 'Muhammad Rizky',
                'nik_suami'          => '3209101112920009',
                'nama_istri'         => 'Nabila Putri',
                'nik_istri'          => '3209104804950010',
                'tanggal_putusan'    => '2025-05-18',
                'tanggal_akta_cerai' => '2025-06-02',
                'tahun_perkara'      => 2025,
                'lokasi_rak'         => 'Rak C-02',
                'lokasi_baris'       => 'Baris 1',
                'lokasi_box'         => 'Box 02',
                'catatan_fisik'      => 'Dokumen baru, segel utuh.',
                'file_akta_pdf'      => $samplePdfPath,
                'status'             => 'Sudah Diambil',
                'pengambilan'        => [
                    'nama_pengambil'     => 'Muhammad Rizky',
                    'nik_pengambil'      => '3209101112920009',
                    'hubungan_pengambil' => 'Pihak Berperkara (Suami)',
                    'nomor_hp'           => '082199887766',
                    'foto_wajah'         => $sampleWajahPath,
                    'foto_berkas'        => $sampleBerkasPath,
                    'tanggal'            => Carbon::now()->subHours(4),
                    'catatan'            => 'Pengambilan pihak pemohon.',
                ]
            ],
            [
                'nomor_perkara'      => '0122/Pdt.G/2026/PA.Sbr',
                'nomor_akta_cerai'   => '0085/AC/2026/PA.Sbr',
                'jenis_perkara'      => 'Cerai Gugat',
                'nama_suami'         => 'Eko Prasetyo',
                'nik_suami'          => '3209210906910011',
                'nama_istri'         => 'Fitri Handayani',
                'nik_istri'          => '3209215102940012',
                'tanggal_putusan'    => '2026-01-14',
                'tanggal_akta_cerai' => '2026-01-29',
                'tahun_perkara'      => 2026,
                'lokasi_rak'         => 'Rak C-05',
                'lokasi_baris'       => 'Baris 2',
                'lokasi_box'         => 'Box 01',
                'catatan_fisik'      => 'Berkas tahun berjalan 2026.',
                'file_akta_pdf'      => $samplePdfPath,
                'status'             => 'Tersedia',
            ],
            [
                'nomor_perkara'      => '3310/Pdt.G/2022/PA.Sbr',
                'nomor_akta_cerai'   => '2190/AC/2022/PA.Sbr',
                'jenis_perkara'      => 'Cerai Gugat',
                'nama_suami'         => 'Agus Setiawan',
                'nik_suami'          => '3209051402800013',
                'nama_istri'         => 'Sri Wahyuni',
                'nik_istri'          => '3209056208830014',
                'tanggal_putusan'    => '2022-10-05',
                'tanggal_akta_cerai' => '2022-10-21',
                'tahun_perkara'      => 2022,
                'lokasi_rak'         => 'Rak D-01',
                'lokasi_baris'       => 'Baris 4',
                'lokasi_box'         => 'Box 33',
                'catatan_fisik'      => 'Arsip inaktif/lama.',
                'file_akta_pdf'      => null,
                'status'             => 'Tersedia',
            ],
            [
                'nomor_perkara'      => '0745/Pdt.G/2025/PA.Sbr',
                'nomor_akta_cerai'   => '0490/AC/2025/PA.Sbr',
                'jenis_perkara'      => 'Cerai Talak',
                'nama_suami'         => 'Yusuf Maulana',
                'nik_suami'          => '3209072301880015',
                'nama_istri'         => 'Maya Anggraeni',
                'nik_istri'          => '3209074409900016',
                'tanggal_putusan'    => '2025-04-10',
                'tanggal_akta_cerai' => '2025-04-26',
                'tahun_perkara'      => 2025,
                'lokasi_rak'         => 'Rak B-02',
                'lokasi_baris'       => 'Baris 2',
                'lokasi_box'         => 'Box 11',
                'catatan_fisik'      => 'Tersimpan rapi.',
                'file_akta_pdf'      => $samplePdfPath,
                'status'             => 'Tersedia',
            ],
        ];

        foreach ($dataArsip as $item) {
            $pengambilanData = $item['pengambilan'] ?? null;
            unset($item['pengambilan']);

            $arsip = ArsipAkte::updateOrCreate(
                ['nomor_akta_cerai' => $item['nomor_akta_cerai']],
                $item
            );

            if ($pengambilanData && $arsip->status === 'Sudah Diambil') {
                PengambilanAkte::updateOrCreate(
                    ['arsip_akte_id' => $arsip->id],
                    [
                        'petugas_id'          => $petugas->id,
                        'nama_pengambil'      => $pengambilanData['nama_pengambil'],
                        'nik_pengambil'       => $pengambilanData['nik_pengambil'],
                        'hubungan_pengambil'  => $pengambilanData['hubungan_pengambil'],
                        'nomor_hp'            => $pengambilanData['nomor_hp'],
                        'foto_wajah'          => $pengambilanData['foto_wajah'],
                        'foto_berkas'         => $pengambilanData['foto_berkas'],
                        'tanggal_pengambilan' => $pengambilanData['tanggal'],
                        'catatan'             => $pengambilanData['catatan'],
                    ]
                );
            }
        }
    }
}
