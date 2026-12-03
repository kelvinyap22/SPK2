<?php

namespace Database\Seeders;

use App\Models\Alternatif;
use Illuminate\Database\Seeder;

class AlternatifSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data sampel lama (jika pernah di-seed sebelumnya) agar tidak duplikat dengan A1-A20
        Alternatif::whereIn('kode_alternatif', [
            '16114836',
            '16114840',
            '16114843',
            '16114880',
        ])->delete();

        $alternatifs = [
            ['kode_alternatif' => 'A1',  'nama' => 'Aditya Rahmadi'],
            ['kode_alternatif' => 'A2',  'nama' => 'Alma Ariana'],
            ['kode_alternatif' => 'A3',  'nama' => 'Anisa Ulansari'],
            ['kode_alternatif' => 'A4',  'nama' => 'Arya Budiman'],
            ['kode_alternatif' => 'A5',  'nama' => 'Ayu Diastini'],
            ['kode_alternatif' => 'A6',  'nama' => 'Baiq Ayu'],
            ['kode_alternatif' => 'A7',  'nama' => 'Cecar Nurcahyadi'],
            ['kode_alternatif' => 'A8',  'nama' => 'Eka Sabrina'],
            ['kode_alternatif' => 'A9',  'nama' => 'Leli Dwi Pratiwi'],
            ['kode_alternatif' => 'A10', 'nama' => 'Hofifah'],
            ['kode_alternatif' => 'A11', 'nama' => 'Yusril Ihza Islami'],
            ['kode_alternatif' => 'A12', 'nama' => 'Yulanda Debora'],
            ['kode_alternatif' => 'A13', 'nama' => 'Yudha Krisnadi'],
            ['kode_alternatif' => 'A14', 'nama' => 'Wina Wulandari'],
            ['kode_alternatif' => 'A15', 'nama' => 'Risma Yunida'],
            ['kode_alternatif' => 'A16', 'nama' => 'Regar Febryan Adha'],
            ['kode_alternatif' => 'A17', 'nama' => 'Norma Noviani'],
            ['kode_alternatif' => 'A18', 'nama' => 'Muhammad Riyandana Putra'],
            ['kode_alternatif' => 'A19', 'nama' => 'Muchamad Ruchyat Cahyana'],
            ['kode_alternatif' => 'A20', 'nama' => 'Mona Febrianti'],
        ];

        foreach ($alternatifs as $alt) {
            Alternatif::updateOrCreate(
                ['kode_alternatif' => $alt['kode_alternatif']],
                [
                    'nama' => $alt['nama'],
                    'kelas' => null,
                    'jurusan' => null,
                ]
            );
        }
    }
}
