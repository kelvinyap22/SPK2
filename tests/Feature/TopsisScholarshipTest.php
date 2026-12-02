<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Perhitungan;
use App\Services\TopsisService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopsisScholarshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_weights_scale_1_to_10_are_summed_divided_and_rounded_to_4_decimals(): void
    {
        $this->post(route('kriteria.store'), [
            'kode' => 'C1',
            'nama' => 'GPA',
            'sifat' => 'benefit',
            'bobot_awal' => 8,
        ])->assertRedirect();

        $this->post(route('kriteria.store'), [
            'kode' => 'C2',
            'nama' => 'Parents Income',
            'sifat' => 'cost',
            'bobot_awal' => 4,
        ])->assertRedirect();

        $this->post(route('kriteria.store'), [
            'kode' => 'C3',
            'nama' => 'Dependents',
            'sifat' => 'benefit',
            'bobot_awal' => 3,
        ])->assertRedirect();

        // Total = 8 + 4 + 3 = 15
        // C1 = 8/15 = 0.5333, C2 = 4/15 = 0.2667, C3 = 3/15 = 0.2000
        $this->assertEquals(0.5333, Kriteria::where('kode', 'C1')->first()->bobot);
        $this->assertEquals(0.2667, Kriteria::where('kode', 'C2')->first()->bobot);
        $this->assertEquals(0.2000, Kriteria::where('kode', 'C3')->first()->bobot);
    }

    public function test_batch_weight_update_and_topsis_calculation_with_relations(): void
    {
        $c1 = Kriteria::create(['kode' => 'C1', 'nama' => 'GPA', 'sifat' => 'benefit', 'bobot_awal' => 10, 'bobot' => 0]);
        $c2 = Kriteria::create(['kode' => 'C2', 'nama' => 'Income', 'sifat' => 'cost', 'bobot_awal' => 5, 'bobot' => 0]);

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

        // Verify BelongsToMany relation
        $this->assertCount(2, $a1->kriterias);

        $response = $this->post(route('topsis.hitung'), [
            'nama_sesi' => 'Test Scholarship 2026',
        ]);

        $perhitungan = Perhitungan::first();
        $this->assertNotNull($perhitungan);
        $response->assertRedirect(route('topsis.show', $perhitungan->id));

        // Verify relational HasilPerhitungan rows
        $this->assertCount(2, $perhitungan->hasils);
        $top = $perhitungan->hasils->first();
        $this->assertEquals($a1->id, $top->alternatif_id);
        $this->assertEquals(1, $top->peringkat);
        $this->assertEquals('Peringkat 1', $top->status_kelayakan);

        $this->get(route('topsis.index'))->assertOk()->assertSee('SPK Beasiswa')->assertDontSee('How It Works')->assertDontSee('Quota (Top N)');
        $this->get(route('topsis.show', $perhitungan->id))
            ->assertOk()
            ->assertSee('Alice')
            ->assertSee('Peringkat 1')
            ->assertDontSee('Print Report')
            ->assertDontSee('Recommended Scholarship Recipient');
    }
}
