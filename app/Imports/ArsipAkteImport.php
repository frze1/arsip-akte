<?php

namespace App\Imports;

use App\Models\ArsipAkte;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\ToModel;
use Maatwebsite\Excel\Concerns\WithBatchInserts;
use Maatwebsite\Excel\Concerns\WithChunkReading;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;

class ArsipAkteImport implements ToModel, WithHeadingRow, WithBatchInserts, WithChunkReading
{
    protected int $importedCount = 0;

    public function model(array $row)
    {
        // Skip if vital fields are empty
        if (empty($row['nomor_perkara']) && empty($row['nomor_akta_cerai'])) {
            return null;
        }

        $tahun = !empty($row['tahun_perkara']) ? (int) $row['tahun_perkara'] : null;
        if (!$tahun) {
            // Try extracting year from nomor perkara (e.g. 1234/Pdt.G/2023/PA.Sbr)
            if (preg_match('/\/(\d{4})\//', (string) ($row['nomor_perkara'] ?? ''), $matches)) {
                $tahun = (int) $matches[1];
            } else {
                $tahun = (int) date('Y');
            }
        }

        $this->importedCount++;

        return new ArsipAkte([
            'nomor_perkara'       => trim($row['nomor_perkara'] ?? '-'),
            'nomor_akta_cerai'    => trim($row['nomor_akta_cerai'] ?? '-'),
            'jenis_perkara'       => !empty($row['jenis_perkara']) ? trim($row['jenis_perkara']) : 'Cerai Gugat',
            'nama_suami'          => trim($row['nama_suami'] ?? '-'),
            'nik_suami'           => !empty($row['nik_suami']) ? trim((string) $row['nik_suami']) : null,
            'nama_istri'          => trim($row['nama_istri'] ?? '-'),
            'nik_istri'           => !empty($row['nik_istri']) ? trim((string) $row['nik_istri']) : null,
            'tanggal_putusan'     => $this->transformDate($row['tanggal_putusan'] ?? null),
            'tanggal_akta_cerai'  => $this->transformDate($row['tanggal_akta_cerai'] ?? null),
            'tahun_perkara'       => $tahun,
            'lokasi_rak'          => !empty($row['lokasi_rak']) ? trim($row['lokasi_rak']) : 'Rak Umum',
            'lokasi_baris'        => !empty($row['lokasi_baris']) ? trim($row['lokasi_baris']) : null,
            'lokasi_box'          => !empty($row['lokasi_box']) ? trim($row['lokasi_box']) : null,
            'catatan_fisik'       => !empty($row['catatan_fisik']) ? trim($row['catatan_fisik']) : null,
            'status'              => 'Tersedia',
        ]);
    }

    public function batchSize(): int
    {
        return 500;
    }

    public function chunkSize(): int
    {
        return 500;
    }

    public function getImportedCount(): int
    {
        return $this->importedCount;
    }

    private function transformDate($value): ?string
    {
        if (empty($value)) {
            return null;
        }

        try {
            if (is_numeric($value)) {
                return Carbon::instance(ExcelDate::excelToDateTimeObject((float) $value))->format('Y-m-d');
            }

            return Carbon::parse($value)->format('Y-m-d');
        } catch (\Throwable $e) {
            return null;
        }
    }
}

