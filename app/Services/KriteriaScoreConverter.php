<?php

namespace App\Services;

use App\Models\Kriteria;

class KriteriaScoreConverter
{
    public const TYPE_GAJI = 'gaji';
    public const TYPE_JARAK = 'jarak';

    public function detectAutoType(Kriteria $kriteria): ?string
    {
        $kode = strtoupper(trim($kriteria->kode));
        $nama = strtolower(trim($kriteria->nama));

        if ($kode === 'C2' || str_contains($nama, 'penghasilan') || str_contains($nama, 'gaji')) {
            return self::TYPE_GAJI;
        }

        if ($kode === 'C4' || str_contains($nama, 'jarak')) {
            return self::TYPE_JARAK;
        }

        return null;
    }

    public function convert(Kriteria $kriteria, float $rawValue): float
    {
        return match ($this->detectAutoType($kriteria)) {
            self::TYPE_GAJI => (float) $this->convertGajiToScore($rawValue),
            self::TYPE_JARAK => (float) $this->convertJarakToScore($rawValue),
            default => $rawValue,
        };
    }

    /**
     * Convert monthly parents' salary (Rp) to TOPSIS scale 1-10:
     * 1: > 4.000.000, 2: 3.5jt-4jt, ..., 9: < 500.000, 10: Tidak berpenghasilan (0).
     */
    public function convertGajiToScore(float|int $gaji): int
    {
        if ($gaji <= 0) {
            return 10;
        }
        if ($gaji < 500000) {
            return 9;
        }
        if ($gaji <= 1000000) {
            return 8;
        }
        if ($gaji <= 1500000) {
            return 7;
        }
        if ($gaji <= 2000000) {
            return 6;
        }
        if ($gaji <= 2500000) {
            return 5;
        }
        if ($gaji <= 3000000) {
            return 4;
        }
        if ($gaji <= 3500000) {
            return 3;
        }
        if ($gaji <= 4000000) {
            return 2;
        }

        return 1;
    }

    /**
     * Convert distance from home to school (Km) to TOPSIS scale 1-8:
     * 1: < 1 Km, 2: 1-1.5 Km, ..., 7: 3.5-4 Km, 8: > 4 Km.
     */
    public function convertJarakToScore(float $jarak): int
    {
        if ($jarak < 1) {
            return 1;
        }
        if ($jarak <= 1.5) {
            return 2;
        }
        if ($jarak <= 2) {
            return 3;
        }
        if ($jarak <= 2.5) {
            return 4;
        }
        if ($jarak <= 3) {
            return 5;
        }
        if ($jarak <= 3.5) {
            return 6;
        }
        if ($jarak <= 4) {
            return 7;
        }

        return 8;
    }
}
