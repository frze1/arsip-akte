<?php

namespace Tests\Feature;

use App\Exports\ArsipAkteTemplateExport;
use App\Models\ArsipAkte;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Maatwebsite\Excel\Facades\Excel;
use Tests\TestCase;

class ArsipImportTest extends TestCase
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

    public function test_petugas_can_import_excel_massal()
    {
        // Generate real excel file using template export
        $filePath = 'temp/sample_import.xlsx';
        Excel::store(new ArsipAkteTemplateExport, $filePath, 'public');

        $fullPath = Storage::disk('public')->path($filePath);

        $uploadedFile = new UploadedFile(
            $fullPath,
            'sample_import.xlsx',
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            null,
            true
        );

        $response = $this->actingAs($this->petugas)->post('/arsip/import', [
            'file_excel' => $uploadedFile,
        ]);

        $response->assertRedirect('/arsip');
        $response->assertSessionHas('success');

        // Check imported records
        $this->assertDatabaseHas('arsip_akte', [
            'nomor_akta_cerai' => '0812/AC/2023/PA.Sbr',
            'nama_suami'       => 'Ahmad Fauzi',
            'nama_istri'       => 'Siti Aminah',
            'lokasi_rak'       => 'Rak A-01',
        ]);

        $this->assertDatabaseHas('arsip_akte', [
            'nomor_akta_cerai' => '1102/AC/2024/PA.Sbr',
            'nama_suami'       => 'Budi Santoso',
            'nama_istri'       => 'Dewi Lestari',
            'lokasi_rak'       => 'Rak B-03',
        ]);
    }
}

