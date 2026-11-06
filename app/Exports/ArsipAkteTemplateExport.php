<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class ArsipAkteTemplateExport implements FromArray, WithHeadings, WithStyles
{
    public function headings(): array
    {
        return [
            'nomor_perkara',
            'nomor_akta_cerai',
            'jenis_perkara',
            'nama_suami',
            'nik_suami',
            'nama_istri',
            'nik_istri',
            'tanggal_putusan',
            'tanggal_akta_cerai',
            'tahun_perkara',
            'lokasi_rak',
            'lokasi_baris',
            'lokasi_box',
            'catatan_fisik',
        ];
    }

    public function array(): array
    {
        return [
            [
                '1425/Pdt.G/2023/PA.Sbr',
                '0812/AC/2023/PA.Sbr',
                'Cerai Gugat',
                'Ahmad Fauzi',
                '3209121508850001',
                'Siti Aminah',
                '3209125403880002',
                '2023-08-15',
                '2023-09-01',
                2023,
                'Rak A-01',
                'Baris 2',
                'Box 12',
                'Dokumen fisik dalam kondisi baik',
            ],
            [
                '1980/Pdt.G/2024/PA.Sbr',
                '1102/AC/2024/PA.Sbr',
                'Cerai Talak',
                'Budi Santoso',
                '3209141005870003',
                'Dewi Lestari',
                '3209145209890004',
                '2024-02-20',
                '2024-03-05',
                2024,
                'Rak B-03',
                'Baris 1',
                'Box 04',
                'Lengkap dengan salinan putusan',
            ],
        ];
    }

    public function styles(Worksheet $sheet)
    {
        return [
            1 => ['font' => ['bold' => true]],
        ];
    }
}

