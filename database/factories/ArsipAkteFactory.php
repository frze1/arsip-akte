<?php

namespace Database\Factories;

use App\Models\ArsipAkte;
use Illuminate\Database\Eloquent\Factories\Factory;

class ArsipAkteFactory extends Factory
{
    protected $model = ArsipAkte::class;

    public function definition(): array
    {
        $num = fake()->unique()->numberBetween(100, 9999);
        $year = fake()->numberBetween(2021, 2026);

        return [
            'nomor_perkara'       => "{$num}/Pdt.G/{$year}/PA.Sbr",
            'nomor_akta_cerai'    => sprintf("%04d/AC/{$year}/PA.Sbr", fake()->unique()->numberBetween(1, 9999)),
            'jenis_perkara'       => fake()->randomElement(['Cerai Gugat', 'Cerai Talak']),
            'nama_suami'          => fake()->firstNameMale() . ' ' . fake()->lastName(),
            'nik_suami'           => fake()->numerify('3209##############'),
            'nama_istri'          => fake()->firstNameFemale() . ' ' . fake()->lastName(),
            'nik_istri'           => fake()->numerify('3209##############'),
            'tanggal_putusan'     => fake()->date(),
            'tanggal_akta_cerai'  => fake()->date(),
            'tahun_perkara'       => $year,
            'lokasi_rak'          => 'Rak ' . fake()->randomElement(['A', 'B', 'C', 'D']) . '-' . sprintf('%02d', fake()->numberBetween(1, 10)),
            'lokasi_baris'        => 'Baris ' . fake()->numberBetween(1, 5),
            'lokasi_box'          => 'Box ' . sprintf('%02d', fake()->numberBetween(1, 20)),
            'catatan_fisik'       => 'Berkas lengkap dalam kondisi rapi.',
            'file_akta_pdf'       => null,
            'status'              => 'Tersedia',
        ];
    }
}

