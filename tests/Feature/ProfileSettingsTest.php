<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Coach;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ProfileSettingsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_profile_settings()
    {
        $response = $this->get(route('profile.settings'));
        $response->assertRedirect(route('login'));
    }

    public function test_user_can_view_profile_settings()
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user)->get(route('profile.settings'));
        
        $response->assertStatus(200);
        $response->assertSee($user->name);
        $response->assertSee($user->email);
    }

    public function test_user_can_update_profile_details()
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'New Name',
            'email' => 'new@example.com',
        ]);

        $response->assertRedirect(route('profile.settings'));
        $response->assertSessionHas('success');

        $this->assertDatabaseHas('users', [
            'id' => $user->id,
            'name' => 'New Name',
            'email' => 'new@example.com',
        ]);
    }

    public function test_user_updates_sync_with_coach_model()
    {
        $user = User::factory()->create([
            'name' => 'Old Name',
            'email' => 'old@example.com',
        ]);

        $coach = Coach::create([
            'kode_pelatih' => 'PLT-001',
            'nama_lengkap' => 'Old Name',
            'nik' => '1234567890123456',
            'tempat_lahir' => 'Cirebon',
            'tanggal_lahir' => '1990-01-01',
            'nomor_hp' => '08123456789',
            'email' => 'old@example.com',
            'alamat' => 'Address here',
            'domisili' => 'Cirebon',
            'pendidikan_terakhir' => 'S1',
            'status' => 'aktif',
            'user_id' => $user->id,
        ]);

        $response = $this->actingAs($user)->put(route('profile.update'), [
            'name' => 'New Name',
            'email' => 'new@example.com',
        ]);

        $response->assertRedirect(route('profile.settings'));

        $this->assertDatabaseHas('coaches', [
            'id' => $coach->id,
            'nama_lengkap' => 'New Name',
            'email' => 'new@example.com',
        ]);
    }

    public function test_user_can_change_password()
    {
        $user = User::factory()->create([
            'password' => Hash::make('old-password'),
        ]);

        $response = $this->actingAs($user)->put(route('profile.password'), [
            'current_password' => 'old-password',
            'password' => 'new-password-123',
            'password_confirmation' => 'new-password-123',
        ]);

        $response->assertRedirect(route('profile.settings'));
        $response->assertSessionHas('success');

        $user->refresh();
        $this->assertTrue(Hash::check('new-password-123', $user->password));
    }
}
