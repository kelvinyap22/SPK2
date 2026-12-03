<?php

namespace Tests\Feature;

use App\Models\Alternatif;
use App\Models\Kriteria;
use App\Models\Penilaian;
use App\Models\Perhitungan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TopsisScholarshipTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_login_and_users_can_register_login_logout(): void
    {
        $this->get(route('topsis.index'))->assertRedirect(route('login'));

        $this->get(route('login'))->assertOk()->assertSee('Masuk');
        $this->get(route('register'))->assertOk()->assertSee('Buat Akun Baru');

        $this->post(route('register.submit'), [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('topsis.index'));

        $this->assertAuthenticated();
        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();

        $this->post(route('login.submit'), [
            'email' => 'siti@example.com',
            'password' => 'rahasia123',
        ])->assertRedirect(route('topsis.index'));

        $this->assertAuthenticated();
    }

    public function test_weights_scale_1_to_10_are_summed_divided_and_rounded_to_4_decimals(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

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
        $response->assertRedirect(route('topsis.show', $perhitungan->id));

        // Different user logs in and sees who calculated the session
        $this->actingAs($userB);
        $this->get(route('topsis.index'))
            ->assertOk()
            ->assertSee('SPK Beasiswa')
            ->assertSee('Andi Pratama')
            ->assertSee('Dewi Lestari');

        $this->get(route('topsis.show', $perhitungan->id))
            ->assertOk()
            ->assertSee('Alice')
            ->assertSee('Peringkat 1')
            ->assertSee('Andi Pratama');
    }
}
