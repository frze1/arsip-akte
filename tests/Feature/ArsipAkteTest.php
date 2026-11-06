<?php

namespace Tests\Feature;

use App\Models\ArsipAkte;
use App\Models\PengambilanAkte;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ArsipAkteTest extends TestCase
{
    use RefreshDatabase;

    protected User $petugas;

    protected function setUp(): void
    {
        parent::setUp();
        $this->withoutVite();
        Storage::fake('public');

        $this->petugas = User::factory()->create([
            'name'     => 'Petugas Loket Arsip',
            'username' => 'petugas',
            'email'    => 'petugas@pasumber.go.id',
            'password' => Hash::make('petugas123'),
        ]);
    }

    public function test_guest_is_redirected_to_login()
    {
        $response = $this->get('/arsip');
        $response->assertRedirect('/login');
    }

    public function test_petugas_can_login_with_valid_credentials()
    {
        $response = $this->post('/login', [
            'login'    => 'petugas',
            'password' => 'petugas123',
        ]);

        $response->assertRedirect('/arsip');
        $this->assertAuthenticatedAs($this->petugas);
    }

    public function test_login_fails_with_invalid_credentials()
    {
        $response = $this->from('/login')->post('/login', [
            'login'    => 'petugas',
            'password' => 'wrong-password',
        ]);

        $response->assertRedirect('/login');
        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }

    public function test_dashboard_renders_with_omni_search_and_metrics()
    {
        ArsipAkte::factory()->create([
            'nomor_akta_cerai' => '0101/AC/2024/PA.Sbr',
            'nomor_perkara'    => '0500/Pdt.G/2024/PA.Sbr',
            'nama_suami'       => 'Budi Prasetyo',
            'nama_istri'       => 'Ratna Sari',
            'tahun_perkara'    => 2024,
            'status'           => 'Tersedia',
            'lokasi_rak'       => 'Rak A-01',
        ]);

        $response = $this->actingAs($this->petugas)->get('/arsip');

        $response->assertStatus(200);
        $response->assertSee('SIP-AKTA');
        $response->assertSee('0101/AC/2024/PA.Sbr');
        $response->assertSee('Budi Prasetyo');
        $response->assertSee('Rak A-01');
    }

    public function test_omni_search_filters_results_correctly()
    {
        ArsipAkte::factory()->create([
            'nomor_akta_cerai' => '1111/AC/2023/PA.Sbr',
            'nama_suami'       => 'Ahmad Zulkarnain',
            'nama_istri'       => 'Dewi Anggun',
            'status'           => 'Tersedia',
            'tahun_perkara'    => 2023,
            'lokasi_rak'       => 'Rak B-01',
        ]);

        ArsipAkte::factory()->create([
            'nomor_akta_cerai' => '2222/AC/2024/PA.Sbr',
            'nama_suami'       => 'Joko Susilo',
            'nama_istri'       => 'Nur Halimah',
            'status'           => 'Sudah Diambil',
            'tahun_perkara'    => 2024,
            'lokasi_rak'       => 'Rak C-01',
        ]);

        // Search by keyword "Zulkarnain"
        $response = $this->actingAs($this->petugas)->get('/arsip?q=Zulkarnain');
        $response->assertStatus(200);
        $response->assertSee('1111/AC/2023/PA.Sbr');
        $response->assertDontSee('2222/AC/2024/PA.Sbr');

        // Filter by status "Sudah Diambil"
        $responseStatus = $this->actingAs($this->petugas)->get('/arsip?status=Sudah+Diambil');
        $responseStatus->assertStatus(200);
        $responseStatus->assertSee('2222/AC/2024/PA.Sbr');
        $responseStatus->assertDontSee('1111/AC/2023/PA.Sbr');
    }

    public function test_manual_crud_creates_arsip_successfully()
    {
        $response = $this->actingAs($this->petugas)->post('/arsip', [
            'nomor_perkara'       => '0999/Pdt.G/2024/PA.Sbr',
            'nomor_akta_cerai'    => '0777/AC/2024/PA.Sbr',
            'jenis_perkara'       => 'Cerai Gugat',
            'nama_suami'          => 'Wahyu Pratama',
            'nik_suami'           => '3209121212880001',
            'nama_istri'          => 'Dian Sastrowardoyo',
            'nik_istri'           => '3209124405900002',
            'tahun_perkara'       => 2024,
            'lokasi_rak'          => 'Rak A-05',
            'lokasi_baris'        => 'Baris 3',
            'lokasi_box'          => 'Box 10',
            'file_akta_pdf'       => UploadedFile::fake()->create('salinan_akta.pdf', 500, 'application/pdf'),
        ]);

        $response->assertRedirect('/arsip');
        $this->assertDatabaseHas('arsip_akte', [
            'nomor_akta_cerai' => '0777/AC/2024/PA.Sbr',
            'nama_suami'       => 'Wahyu Pratama',
            'lokasi_rak'       => 'Rak A-05',
            'status'           => 'Tersedia',
        ]);
    }

    public function test_pdf_preview_streamed_inline()
    {
        $dummyPdfPath = 'akta_pdf/test_akte.pdf';
        Storage::disk('public')->put($dummyPdfPath, '%PDF-1.4 test dummy content');

        $arsip = ArsipAkte::factory()->create([
            'nomor_akta_cerai' => '0888/AC/2024/PA.Sbr',
            'file_akta_pdf'    => $dummyPdfPath,
            'status'           => 'Tersedia',
        ]);

        $response = $this->actingAs($this->petugas)->get("/arsip/{$arsip->id}/pdf");

        $response->assertStatus(200);
        $response->assertHeader('Content-Type', 'application/pdf');
        $this->assertStringContainsString('inline', $response->headers->get('Content-Disposition'));
    }

    public function test_pengambilan_validates_16_digit_nik()
    {
        $arsip = ArsipAkte::factory()->create([
            'status' => 'Tersedia',
        ]);

        // Test with invalid 12-digit NIK
        $response = $this->actingAs($this->petugas)->post("/arsip/{$arsip->id}/ambil", [
            'nama_pengambil'     => 'Warga Pemohon',
            'nik_pengambil'      => '123456789012', // Only 12 digits
            'hubungan_pengambil' => 'Pihak Berperkara (Suami)',
            'foto_wajah_file'    => UploadedFile::fake()->image('wajah.jpg', 600, 600),
        ]);

        $response->assertSessionHasErrors('nik_pengambil');
        $this->assertEquals('Tersedia', $arsip->fresh()->status);
    }

    public function test_successful_pengambilan_updates_status_and_creates_record()
    {
        $arsip = ArsipAkte::factory()->create([
            'status' => 'Tersedia',
        ]);

        $response = $this->actingAs($this->petugas)->post("/arsip/{$arsip->id}/ambil", [
            'nama_pengambil'     => 'Ahmad Fadillah',
            'nik_pengambil'      => '3209121234567890', // Valid 16 digits
            'hubungan_pengambil' => 'Pihak Berperkara (Suami)',
            'nomor_hp'           => '081234567890',
            'foto_wajah_file'    => UploadedFile::fake()->image('foto_wajah.jpg', 800, 800),
            'catatan'            => 'KTP fisik telah diperiksa dan sesuai.',
        ]);

        $response->assertRedirect('/arsip');
        $this->assertEquals('Sudah Diambil', $arsip->fresh()->status);

        $this->assertDatabaseHas('pengambilan_akte', [
            'arsip_akte_id'  => $arsip->id,
            'nama_pengambil' => 'Ahmad Fadillah',
            'nik_pengambil'  => '3209121234567890',
        ]);
    }

    public function test_cannot_process_pengambilan_for_already_taken_arsip()
    {
        $arsip = ArsipAkte::factory()->create([
            'status' => 'Sudah Diambil',
        ]);

        $response = $this->actingAs($this->petugas)->post("/arsip/{$arsip->id}/ambil", [
            'nama_pengambil'     => 'Pihak Kedua',
            'nik_pengambil'      => '3209121234567890',
            'hubungan_pengambil' => 'Pihak Berperkara',
            'foto_wajah_file'    => UploadedFile::fake()->image('wajah.jpg', 400, 400),
        ]);

        $response->assertSessionHas('error');
    }

    public function test_detail_arsip_page_renders_successfully()
    {
        $arsip = ArsipAkte::factory()->create([
            'nomor_akta_cerai' => '0555/AC/2024/PA.Sbr',
            'status'           => 'Tersedia',
        ]);

        $response = $this->actingAs($this->petugas)->get("/arsip/{$arsip->id}");

        $response->assertStatus(200);
        $response->assertSee('0555/AC/2024/PA.Sbr');
    }

    public function test_menu_1_dashboard_renders()
    {
        $response = $this->actingAs($this->petugas)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertSee('Statistik Serah Terima Harian');
    }

    public function test_menu_2_pencarian_arsip_renders()
    {
        $response = $this->actingAs($this->petugas)->get('/arsip');
        $response->assertStatus(200);
        $response->assertSee('Daftar &amp; Pencarian Arsip Akta Cerai', false);
    }

    public function test_menu_3_detail_berkas_renders()
    {
        $arsip = ArsipAkte::factory()->create([
            'nomor_akta_cerai' => '0777/AC/2025/PA.Sbr',
        ]);

        $response = $this->actingAs($this->petugas)->get('/detail-berkas/' . $arsip->id);
        $response->assertStatus(200);
        $response->assertSee('Detail Informasi Arsip Berkas Fisik');
    }

    public function test_menu_4_verifikasi_pengambilan_renders()
    {
        $arsip = ArsipAkte::factory()->create([
            'status' => 'Tersedia',
        ]);

        $response = $this->actingAs($this->petugas)->get('/verifikasi-pengambilan/' . $arsip->id);
        $response->assertStatus(200);
        $response->assertSee('Formulir Verifikasi &amp; Serah Terima', false);
    }

    public function test_download_excel_template()
    {
        $response = $this->actingAs($this->petugas)->get('/arsip/template');
        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition');
    }
}
