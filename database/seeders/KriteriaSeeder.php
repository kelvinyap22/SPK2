<?php

namespace Database\Seeders;

use App\Models\Kriteria;
use App\Services\TopsisService;
use Illuminate\Database\Seeder;

class KriteriaSeeder extends Seeder
{
    public function run(): void
    {
        $kriterias = [
            [
                'kode' => 'C1',
                'nama' => 'Nilai Rata-Rata Akademik',
                'sifat' => 'benefit',
                'bobot_awal' => 9,
                'bobot' => 0,
                'keterangan' => 'Nilai rata-rata rapor (0 - 100)',
            ],
            [
                'kode' => 'C2',
                'nama' => 'Penghasilan Orang Tua',
                'sifat' => 'cost',
                'bobot_awal' => 8,
                'bobot' => 0,
                'keterangan' => 'Kategori penghasilan (1 - 5, semakin kecil semakin diprioritaskan)',
            ],
            [
                'kode' => 'C3',
                'nama' => 'Tanggungan Orang Tua',
                'sifat' => 'benefit',
                'bobot_awal' => 6,
                'bobot' => 0,
                'keterangan' => 'Jumlah tanggungan keluarga',
            ],
            [
                'kode' => 'C4',
                'nama' => 'Jarak Tempat Tinggal',
                'sifat' => 'benefit',
                'bobot_awal' => 4,
                'bobot' => 0,
                'keterangan' => 'Skor jarak tempuh ke sekolah (1 - 10)',
            ],
            [
                'kode' => 'C5',
                'nama' => 'Kehadiran & Kedisiplinan',
                'sifat' => 'benefit',
                'bobot_awal' => 5,
                'bobot' => 0,
                'keterangan' => 'Skor kehadiran (1 - 5)',
            ],
        ];

        foreach ($kriterias as $k) {
            Kriteria::create($k);
        }

        app(TopsisService::class)->normalizeWeights();
    }
}
