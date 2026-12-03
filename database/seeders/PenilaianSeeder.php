<?php

namespace Database\Seeders;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use Illuminate\Database\Seeder;

class PenilaianSeeder extends Seeder
{
    public function run(): void
    {
        $kriterias = Kriteria::whereIn('kode', ['C1', 'C2', 'C3', 'C4', 'C5'])
            ->get()
            ->keyBy('kode');

        if ($kriterias->count() < 5) {
            $this->command?->error('Data kriteria C1-C5 belum lengkap! Pastikan KriteriaSeeder dijalankan terlebih dahulu.');
            return;
        }

        // Matriks nilai mentah [C1, C2, C3, C4, C5] untuk kandidat A1 - A20
        $matriksNilai = [
            'A1'  => ['C1' => 86, 'C2' => 3,  'C3' => 3, 'C4' => 8, 'C5' => 1],
            'A2'  => ['C1' => 87, 'C2' => 8,  'C3' => 2, 'C4' => 5, 'C5' => 4],
            'A3'  => ['C1' => 79, 'C2' => 9,  'C3' => 3, 'C4' => 7, 'C5' => 2],
            'A4'  => ['C1' => 85, 'C2' => 3,  'C3' => 5, 'C4' => 4, 'C5' => 4],
            'A5'  => ['C1' => 88, 'C2' => 6,  'C3' => 2, 'C4' => 8, 'C5' => 1],
            'A6'  => ['C1' => 82, 'C2' => 3,  'C3' => 1, 'C4' => 6, 'C5' => 3],
            'A7'  => ['C1' => 82, 'C2' => 3,  'C3' => 5, 'C4' => 8, 'C5' => 4],
            'A8'  => ['C1' => 83, 'C2' => 6,  'C3' => 3, 'C4' => 7, 'C5' => 4],
            'A9'  => ['C1' => 86, 'C2' => 1,  'C3' => 1, 'C4' => 3, 'C5' => 4],
            'A10' => ['C1' => 86, 'C2' => 3,  'C3' => 2, 'C4' => 6, 'C5' => 3],
            'A11' => ['C1' => 81, 'C2' => 4,  'C3' => 2, 'C4' => 4, 'C5' => 2],
            'A12' => ['C1' => 86, 'C2' => 9,  'C3' => 5, 'C4' => 6, 'C5' => 3],
            'A13' => ['C1' => 82, 'C2' => 3,  'C3' => 4, 'C4' => 6, 'C5' => 3],
            'A14' => ['C1' => 79, 'C2' => 6,  'C3' => 3, 'C4' => 8, 'C5' => 3],
            'A15' => ['C1' => 80, 'C2' => 4,  'C3' => 1, 'C4' => 5, 'C5' => 4],
            'A16' => ['C1' => 89, 'C2' => 10, 'C3' => 3, 'C4' => 6, 'C5' => 4],
            'A17' => ['C1' => 84, 'C2' => 6,  'C3' => 2, 'C4' => 4, 'C5' => 4],
            'A18' => ['C1' => 81, 'C2' => 6,  'C3' => 1, 'C4' => 6, 'C5' => 4],
            'A19' => ['C1' => 85, 'C2' => 6,  'C3' => 5, 'C4' => 4, 'C5' => 2],
            'A20' => ['C1' => 83, 'C2' => 5,  'C3' => 1, 'C4' => 8, 'C5' => 3],
        ];

        $alternatifs = Alternatif::whereIn('kode_alternatif', array_keys($matriksNilai))->get();

        foreach ($alternatifs as $alt) {
            $scores = $matriksNilai[$alt->kode_alternatif];

            foreach ($scores as $kodeKriteria => $nilai) {
                $krit = $kriterias->get($kodeKriteria);
                if (!$krit) {
                    continue;
                }

                Penilaian::updateOrCreate(
                    [
                        'alternatif_id' => $alt->id,
                        'kriteria_id' => $krit->id,
                    ],
                    [
                        'nilai' => $nilai,
                    ]
                );
            }
        }
    }
}
