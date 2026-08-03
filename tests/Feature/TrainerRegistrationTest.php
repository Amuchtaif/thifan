<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\User;
use App\Models\Coach;
use App\Models\TrainerRegistration;

class TrainerRegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test public registration page loading.
     */
    public function test_registration_page_is_accessible()
    {
        $response = $this->get('/pendaftaran-pelatih');
        $response->assertStatus(200);
        $response->assertSee('Pendaftaran Pelatih Baru');
        $response->assertSee('provinsi_code');
        $response->assertSee('niat_nik');
    }

    /**
     * Test public AJAX NIATH generation endpoint.
     */
    public function test_public_ajax_generate_niath()
    {
        $response = $this->postJson('/pendaftaran-pelatih/generate-niath', [
            'kode_prov' => '32', // Jawa Barat
            'tanggal_lahir' => '1995-04-12',
        ]);

        $response->assertStatus(200);
        $response->assertJson([
            'success' => true
        ]);
        
        $niath = $response->json('niat');
        // Type: 2 (Pelatih)
        // Prov: 32 (Jawa Barat)
        // Birth Year: 95 (from 1995)
        // Entry Year: 26 (from 2026)
        // Serial: 021 (First pelatih starts at 21)
        $this->assertEquals('2329526021', $niath);
    }

    /**
     * Test registration submission.
     */
    public function test_trainer_registration_submission()
    {
        $response = $this->post('/pendaftaran-pelatih', [
            'nama_lengkap' => 'Ahmad Suhu',
            'provinsi_code' => '32',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1995-04-12',
            'alamat_lengkap' => 'Jl. Kebon Jeruk No. 5',
            'domisili' => 'Bandung',
            'tahun_latihan' => 2012,
            'tingkatan' => 'Kotlu',
            'lanah' => json_encode(['Lanah Bandung', 'Lanah Cirebon']),
            'email' => 'ahmad.suhu@gmail.com',
            'whatsapp' => '081234567890',
            'password' => 'secret123',
        ]);

        $response->assertRedirect('/pendaftaran-pelatih/sukses');

        // Check if registration record is saved
        $this->assertDatabaseHas('trainer_registrations', [
            'nama_lengkap' => 'Ahmad Suhu',
            'email' => 'ahmad.suhu@gmail.com',
            'whatsapp' => '081234567890',
            'niat_nik' => '2329526021',
        ]);

        // Check if user is created
        $this->assertDatabaseHas('users', [
            'name' => 'Ahmad Suhu',
            'email' => 'ahmad.suhu@gmail.com',
        ]);

        // Check if coach is created
        $this->assertDatabaseHas('coaches', [
            'nama_lengkap' => 'Ahmad Suhu',
            'kode_pelatih' => '2329526021',
            'nik' => '2329526021',
        ]);
    }
}
