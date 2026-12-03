<?php

namespace Tests\Feature;

use App\Models\Perhitungan;
use App\Models\User;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthAndUserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_and_register_is_disabled(): void
    {
        $this->get(route('topsis.index'))->assertRedirect(route('login'));
        $this->get(route('users.index'))->assertRedirect(route('login'));

        $this->get('/register')->assertNotFound();
        $this->post('/register', [
            'name' => 'Hacker',
            'email' => 'hacker@example.com',
            'password' => 'password123',
        ])->assertNotFound();

        $this->get(route('login'))
            ->assertOk()
            ->assertSee('Masuk ke Sistem')
            ->assertDontSee('/register');
    }

    public function test_user_can_login_with_seeded_credentials_and_logout(): void
    {
        $this->seed(UserSeeder::class);

        $this->post(route('login.attempt'), [
            'email' => 'admin@spk.test',
            'password' => 'wrong-password',
        ])->assertSessionHasErrors('email');

        $this->assertGuest();

        $this->post(route('login.attempt'), [
            'email' => 'admin@spk.test',
            'password' => 'admin123',
        ])->assertRedirect(route('topsis.index'));

        $this->assertAuthenticated();
        $this->assertEquals('admin@spk.test', auth()->user()->email);

        $this->post(route('logout'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_authenticated_user_can_manage_data_users(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Utama',
            'email' => 'admin@spk.test',
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        // View list
        $this->get(route('users.index'))
            ->assertOk()
            ->assertSee('Admin Utama');

        // Create user
        $this->post(route('users.store'), [
            'name' => 'Petugas Baru',
            'email' => 'baru@spk.test',
            'role' => 'petugas',
            'password' => 'rahasia123',
            'password_confirmation' => 'rahasia123',
        ])->assertRedirect(route('users.index'));

        $created = User::where('email', 'baru@spk.test')->first();
        $this->assertNotNull($created);
        $this->assertEquals('petugas', $created->role);
        $this->assertTrue(Hash::check('rahasia123', $created->password));

        // Update user without changing password
        $this->get(route('users.edit', $created->id))
            ->assertOk()
            ->assertSee('Petugas Baru');

        $this->put(route('users.update', $created->id), [
            'name' => 'Petugas Update',
            'email' => 'baru@spk.test',
            'role' => 'admin',
            'password' => '',
            'password_confirmation' => '',
        ])->assertRedirect(route('users.index'));

        $created->refresh();
        $this->assertEquals('Petugas Update', $created->name);
        $this->assertEquals('admin', $created->role);
        $this->assertTrue(Hash::check('rahasia123', $created->password));

        // Cannot delete currently logged-in user
        $this->delete(route('users.destroy', $admin->id))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Deleting another user preserves historical calculations with null user_id
        $perhitungan = Perhitungan::create([
            'user_id' => $created->id,
            'nama_sesi' => 'Sesi Milik Petugas',
            'kuota_penerima' => 1,
            'detail_proses' => ['ranking' => []],
        ]);

        $this->get(route('users.index'))
            ->assertOk()
            ->assertSee('1 proses');

        $this->delete(route('users.destroy', $created->id))
            ->assertRedirect(route('users.index'))
            ->assertSessionHas('success');
        $this->assertDatabaseMissing('users', ['id' => $created->id]);
        $this->assertNull($perhitungan->fresh()->user_id);
    }
}
