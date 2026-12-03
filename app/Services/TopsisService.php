<?php

namespace App\Services;

use App\Models\Alternatif;
use App\Models\HasilPerhitungan;
use App\Models\Kriteria;
use App\Models\Perhitungan;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class TopsisService
{
    public const WEIGHT_PRECISION = 4;

    /**
     * Normalize all criteria weights from their 1-10 raw input scale.
     * Each normalized weight = round(bobot_awal / sum(bobot_awal), 4).
     */
    public function normalizeWeights(int $precision = self::WEIGHT_PRECISION): array
    {
        $kriterias = Kriteria::orderBy('kode')->get();
        $totalRaw = (int) $kriterias->sum('bobot_awal');

        if ($kriterias->isEmpty() || $totalRaw <= 0) {
            return [
                'total_raw' => 0,
                'total_normalized' => 0.0,
                'kriterias' => $kriterias,
            ];
        }

        foreach ($kriterias as $kriteria) {
            $normalized = round($kriteria->bobot_awal / $totalRaw, $precision);
            if ((float) $kriteria->bobot !== $normalized) {
                $kriteria->update(['bobot' => $normalized]);
            }
        }

        $kriterias = Kriteria::orderBy('kode')->get();

        return [
            'total_raw' => $totalRaw,
            'total_normalized' => round((float) $kriterias->sum('bobot'), $precision),
            'kriterias' => $kriterias,
        ];
    }

    /**
     * Execute full TOPSIS calculation and persist both relational results and step-by-step trace.
     */
    public function calculate(string $namaSesi, int $kuotaPenerima = 1, ?int $userId = null): Perhitungan
    {
        $kriterias = Kriteria::orderBy('kode')->get();

        if ($kriterias->isEmpty()) {
            throw new InvalidArgumentException('Minimal dibutuhkan 1 kriteria sebelum menjalankan perhitungan TOPSIS.');
        }

        if ($kriterias->contains(fn (Kriteria $k) => (float) $k->bobot <= 0)) {
            $weightSummary = $this->normalizeWeights();
            $kriterias = $weightSummary['kriterias'];
        } else {
            $weightSummary = [
                'total_raw' => (int) $kriterias->sum('bobot_awal'),
                'total_normalized' => round((float) $kriterias->sum('bobot'), self::WEIGHT_PRECISION),
                'kriterias' => $kriterias,
            ];
        }

        $alternatifs = Alternatif::with('penilaians')->orderBy('kode_alternatif')->get();

        if ($alternatifs->count() < 2) {
            throw new InvalidArgumentException('Minimal dibutuhkan 2 kandidat beasiswa untuk perbandingan TOPSIS.');
        }

        $kuotaPenerima = max(1, min($kuotaPenerima, $alternatifs->count()));

        // 1. Decision Matrix (X)
        $X = [];
        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $krit) {
                $penilaian = $alt->penilaians->firstWhere('kriteria_id', $krit->id);
                $X[$alt->id][$krit->id] = $penilaian ? (float) $penilaian->nilai : 0.0;
            }
        }

        // 2. Vector Normalization (R)
        $pembagi = [];
        foreach ($kriterias as $krit) {
            $sumSquares = 0.0;
            foreach ($alternatifs as $alt) {
                $sumSquares += pow($X[$alt->id][$krit->id], 2);
            }
            $pembagi[$krit->id] = sqrt($sumSquares);
        }

        $R = [];
        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $krit) {
                $R[$alt->id][$krit->id] = $pembagi[$krit->id] > 0
                    ? $X[$alt->id][$krit->id] / $pembagi[$krit->id]
                    : 0.0;
            }
        }

        // 3. Weighted Normalized Matrix (Y)
        $Y = [];
        foreach ($alternatifs as $alt) {
            foreach ($kriterias as $krit) {
                $Y[$alt->id][$krit->id] = $R[$alt->id][$krit->id] * (float) $krit->bobot;
            }
        }

        // 4. Positive (A+) & Negative (A-) Ideal Solutions
        $A_plus = [];
        $A_minus = [];
        foreach ($kriterias as $krit) {
            $kolomY = array_column($Y, $krit->id);
            if ($krit->sifat === 'benefit') {
                $A_plus[$krit->id] = max($kolomY);
                $A_minus[$krit->id] = min($kolomY);
            } else {
                $A_plus[$krit->id] = min($kolomY);
                $A_minus[$krit->id] = max($kolomY);
            }
        }

        // 5 & 6. Euclidean Distances (D+, D-) & Closeness Coefficient / Preference (V)
        $hasilAkhir = [];
        foreach ($alternatifs as $alt) {
            $sumPlus = 0.0;
            $sumMinus = 0.0;
            foreach ($kriterias as $krit) {
                $sumPlus += pow($Y[$alt->id][$krit->id] - $A_plus[$krit->id], 2);
                $sumMinus += pow($Y[$alt->id][$krit->id] - $A_minus[$krit->id], 2);
            }

            $D_plus = sqrt($sumPlus);
            $D_minus = sqrt($sumMinus);
            $V = ($D_minus + $D_plus) > 0 ? $D_minus / ($D_minus + $D_plus) : 0.0;

            $hasilAkhir[] = [
                'alternatif_id' => $alt->id,
                'kode' => $alt->kode_alternatif,
                'nama' => $alt->nama,
                'kelas' => $alt->kelas,
                'jurusan' => $alt->jurusan,
                'd_plus' => round($D_plus, 4),
                'd_minus' => round($D_minus, 4),
                'preferensi' => round($V, 4),
            ];
        }

        // 7. Sort descending by preference score
        usort($hasilAkhir, function ($a, $b) {
            if ($b['preferensi'] !== $a['preferensi']) {
                return $b['preferensi'] <=> $a['preferensi'];
            }
            return $b['d_minus'] <=> $a['d_minus'];
        });

        foreach ($hasilAkhir as $index => &$row) {
            $rank = $index + 1;
            $row['peringkat'] = $rank;
            $row['status_kelayakan'] = $rank <= 10 ? "Peringkat {$rank}" : "Peringkat #{$rank}";
        }
        unset($row);

        $resolvedUserId = $userId ?? Auth::id();

        return DB::transaction(function () use (
            $resolvedUserId,
            $namaSesi,
            $kuotaPenerima,
            $weightSummary,
            $kriterias,
            $pembagi,
            $X,
            $R,
            $Y,
            $A_plus,
            $A_minus,
            $hasilAkhir
        ) {
            $perhitungan = Perhitungan::create([
                'user_id' => $resolvedUserId,
                'nama_sesi' => $namaSesi,
                'kuota_penerima' => $kuotaPenerima,
                'detail_proses' => [
                    'total_bobot_awal' => $weightSummary['total_raw'],
                    'total_bobot_normal' => $weightSummary['total_normalized'],
                    'kriterias' => $kriterias->toArray(),
                    'pembagi' => $pembagi,
                    'X' => $X,
                    'R' => $R,
                    'Y' => $Y,
                    'A_plus' => $A_plus,
                    'A_minus' => $A_minus,
                    'ranking' => $hasilAkhir,
                ],
            ]);

            foreach ($hasilAkhir as $row) {
                HasilPerhitungan::create([
                    'perhitungan_id' => $perhitungan->id,
                    'alternatif_id' => $row['alternatif_id'],
                    'd_plus' => $row['d_plus'],
                    'd_minus' => $row['d_minus'],
                    'nilai_preferensi' => $row['preferensi'],
                    'peringkat' => $row['peringkat'],
                    'status_kelayakan' => $row['status_kelayakan'],
                ]);
            }

            return $perhitungan->load(['user', 'hasils.alternatif']);
        });
    }
}
