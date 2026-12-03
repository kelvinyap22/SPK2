<?php

namespace Database\Seeders;

use App\Models\Kriteria;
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
                'bobot_awal' => 10,
                'bobot' => 0.4625,
                'keterangan' => 'Nilai rata-rata rapor (0 - 100)',
            ],
            [
                'kode' => 'C2',
                'nama' => 'Penghasilan Orang Tua',
                'sifat' => 'cost',
                'bobot_awal' => 4,
                'bobot' => 0.1951,
                'keterangan' => 'Skala 1 - 10 (otomatis dari nominal gaji)',
            ],
            [
                'kode' => 'C3',
                'nama' => 'Tanggungan Orang Tua',
                'sifat' => 'benefit',
                'bobot_awal' => 4,
                'bobot' => 0.1951,
                'keterangan' => 'Jumlah tanggungan keluarga',
            ],
            [
                'kode' => 'C4',
                'nama' => 'Jarak Tempat Tinggal',
                'sifat' => 'benefit',
                'bobot_awal' => 2,
                'bobot' => 0.0736,
                'keterangan' => 'Skala 1 - 8 (otomatis dari jarak Km)',
            ],
            [
                'kode' => 'C5',
                'nama' => 'Kehadiran & Kedisiplinan',
                'sifat' => 'benefit',
                'bobot_awal' => 2,
                'bobot' => 0.0736,
                'keterangan' => 'Skor kehadiran (1 - 4)',
            ],
        ];

        foreach ($kriterias as $k) {
            Kriteria::updateOrCreate(
                ['kode' => $k['kode']],
                $k
            );
        }
    }
}
