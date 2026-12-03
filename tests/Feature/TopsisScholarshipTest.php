<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Perhitungan;
use App\Models\User;
use App\Services\TopsisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopsisScholarshipTest extends TestCase
{
    use RefreshDatabase;

    protected User $user;

    protected function setUp(): void
    {
        parent::setUp();
        $this->user = User::factory()->create(['name' => 'Operator Uji']);
        $this->actingAs($this->user);
    }

    public function test_weights_scale_1_to_10_are_summed_divided_and_rounded_to_4_decimals(): void
    {
        $this->post(route('kriteria.store'), [
            'kode' => 'C1',
            'nama' => 'Nilai Rapor',
            'sifat' => 'benefit',
            'bobot_awal' => 8,
        ])->assertRedirect();

        $this->post(route('kriteria.store'), [
            'kode' => 'C2',
            'nama' => 'Penghasilan Orang Tua',
            'sifat' => 'cost',
            'bobot_awal' => 4,
        ])->assertRedirect();

        $this->post(route('kriteria.store'), [
            'kode' => 'C3',
            'nama' => 'Tanggungan',
            'sifat' => 'benefit',
            'bobot_awal' => 3,
        ])->assertRedirect();

        $this->assertEquals(0.5333, Kriteria::where('kode', 'C1')->first()->bobot);
        $this->assertEquals(0.2667, Kriteria::where('kode', 'C2')->first()->bobot);
        $this->assertEquals(0.2000, Kriteria::where('kode', 'C3')->first()->bobot);
    }

    public function test_calculation_records_user_and_time_visible_to_other_users(): void
    {
        $userA = User::factory()->create(['name' => 'Andi Pratama']);
        $userB = User::factory()->create(['name' => 'Dewi Lestari']);

        $this->actingAs($userA);

        $c1 = Kriteria::create(['kode' => 'C1', 'nama' => 'Nilai', 'sifat' => 'benefit', 'bobot_awal' => 10, 'bobot' => 0]);
        $c2 = Kriteria::create(['kode' => 'C2', 'nama' => 'Penghasilan', 'sifat' => 'cost', 'bobot_awal' => 5, 'bobot' => 0]);

        $this->post(route('kriteria.weights'), [
            'weights' => [
                $c1->id => 6,
                $c2->id => 4,
            ],
        ])->assertRedirect();

        $this->assertEquals(0.6000, $c1->fresh()->bobot);
        $this->assertEquals(0.4000, $c2->fresh()->bobot);

        $a1 = Alternatif::create(['kode_alternatif' => 'S01', 'nama' => 'Alice']);
        $a2 = Alternatif::create(['kode_alternatif' => 'S02', 'nama' => 'Bob']);

        Penilaian::create(['alternatif_id' => $a1->id, 'kriteria_id' => $c1->id, 'nilai' => 95]);
        Penilaian::create(['alternatif_id' => $a1->id, 'kriteria_id' => $c2->id, 'nilai' => 2]);
        Penilaian::create(['alternatif_id' => $a2->id, 'kriteria_id' => $c1->id, 'nilai' => 80]);
        Penilaian::create(['alternatif_id' => $a2->id, 'kriteria_id' => $c2->id, 'nilai' => 5]);

        $response = $this->post(route('topsis.hitung'), [
            'nama_sesi' => 'Seleksi Beasiswa 2026',
        ]);

        $perhitungan = Perhitungan::first();
        $this->assertNotNull($perhitungan);
        $this->assertEquals($userA->id, $perhitungan->user_id);
        $this->assertEquals($userA->id, $perhitungan->user->id);
        $this->assertTrue($userA->perhitungans()->whereKey($perhitungan->id)->exists());
        $response->assertRedirect(route('topsis.show', $perhitungan->id));

        // Different user logs in and sees who calculated the session
        $this->actingAs($userB);
        $this->get(route('topsis.index'))
            ->assertOk()
            ->assertSee('SPK Beasiswa')
            ->assertSee('Andi Pratama')
            ->assertSee('Dewi Lestari')
            ->assertDontSee('How It Works')
            ->assertDontSee('Quota (Top N)');

        $this->get(route('topsis.show', $perhitungan->id))
            ->assertOk()
            ->assertSee('Alice')
            ->assertSee('Peringkat 1')
            ->assertSee('Andi Pratama')
            ->assertDontSee('Print Report')
            ->assertDontSee('Recommended Scholarship Recipient');
    }

    public function test_alternatif_store_and_update_automatically_converts_gaji_and_jarak(): void
    {
        $c1 = Kriteria::create(['kode' => 'C1', 'nama' => 'Nilai Rata-Rata Akademik', 'sifat' => 'benefit', 'bobot_awal' => 9, 'bobot' => 0]);
        $c2 = Kriteria::create(['kode' => 'C2', 'nama' => 'Penghasilan Orang Tua', 'sifat' => 'cost', 'bobot_awal' => 8, 'bobot' => 0]);
        $c3 = Kriteria::create(['kode' => 'C3', 'nama' => 'Tanggungan Orang Tua', 'sifat' => 'benefit', 'bobot_awal' => 6, 'bobot' => 0]);
        $c4 = Kriteria::create(['kode' => 'C4', 'nama' => 'Jarak Tempat Tinggal', 'sifat' => 'benefit', 'bobot_awal' => 4, 'bobot' => 0]);
        $c5 = Kriteria::create(['kode' => 'C5', 'nama' => 'Kehadiran', 'sifat' => 'benefit', 'bobot_awal' => 5, 'bobot' => 0]);

        // Gaji 3.200.000 -> skor 3 (3jt - 3.5jt), Jarak 4.5 km -> skor 8 (> 4 km)
        $this->post(route('alternatif.store'), [
            'kode_alternatif' => '2026001',
            'nama' => 'Siti Rahmawati',
            'kelas' => 'XI',
            'jurusan' => 'RPL',
            'nilai' => [
                $c1->id => 88,
                $c2->id => 3200000,
                $c3->id => 4,
                $c4->id => 4.5,
                $c5->id => 4,
            ],
        ])->assertRedirect();

        $alt = Alternatif::where('kode_alternatif', '2026001')->firstOrFail();
        $this->assertEquals(3200000, $alt->gaji);
        $this->assertEquals(4.5, $alt->jarak);
        $this->assertEquals(3, $alt->penilaians()->where('kriteria_id', $c2->id)->first()->nilai);
        $this->assertEquals(8, $alt->penilaians()->where('kriteria_id', $c4->id)->first()->nilai);

        // Update Gaji 0 -> skor 10 (Tidak Berpenghasilan), Jarak 0.8 km -> skor 1 (< 1 km)
        $this->put(route('alternatif.update', $alt->id), [
            'kode_alternatif' => '2026001',
            'nama' => 'Siti Rahmawati',
            'kelas' => 'XI',
            'jurusan' => 'RPL',
            'nilai' => [
                $c1->id => 90,
                $c2->id => 0,
                $c3->id => 4,
                $c4->id => 0.8,
                $c5->id => 4,
            ],
        ])->assertRedirect(route('topsis.index'));

        $alt->refresh();
        $this->assertEquals(0, $alt->gaji);
        $this->assertEquals(0.8, $alt->jarak);
        $this->assertEquals(10, $alt->penilaians()->where('kriteria_id', $c2->id)->first()->nilai);
        $this->assertEquals(1, $alt->penilaians()->where('kriteria_id', $c4->id)->first()->nilai);
    }
}
