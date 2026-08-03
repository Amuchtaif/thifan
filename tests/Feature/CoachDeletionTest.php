<?php

namespace Tests\Feature;

use App\Models\Coach;
use App\Models\Lanah;
use App\Models\Sk;
use App\Models\Tamid;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CoachDeletionTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_delete_coach_with_cascading_data()
    {
        // 1. Setup Data
        // Create Admin to perform the action
        $admin = User::factory()->create([
            'role' => 'super_admin',
        ]);

        // Create Coach and their User account
        $coachUser = User::factory()->create([
            'role' => 'pelatih',
            'email' => 'coach@thifan.com',
        ]);

        $coach = Coach::create([
            'kode_pelatih' => 'P-001',
            'nama_lengkap' => 'Coach One',
            'nik' => '1234567890123456',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '1990-01-01',
            'nomor_hp' => '08123456789',
            'email' => 'coach@thifan.com',
            'alamat' => 'Jl. Kebon Jeruk',
            'domisili' => 'Jakarta',
            'pendidikan_terakhir' => 'S1',
            'tingkatan' => 'Pelatih',
            'status' => 'aktif',
            'user_id' => $coachUser->id,
        ]);

        // Create Lanah and associate it with the Coach
        $lanah = Lanah::create([
            'kode_lanah' => 'L-001',
            'nama_lanah' => 'Lanah Utama',
            'jenjang' => 'Dasar',
            'keterangan' => 'Keterangan Lanah',
            'status' => 'aktif',
        ]);
        $coach->lanahs()->attach($lanah->id);

        // Create Tamid inside the Lanah
        $tamid = Tamid::create([
            'nis_internal' => 'T-001',
            'nama_lengkap' => 'Tamid One',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2010-01-01',
            'nama_ayah' => 'Ayah',
            'nama_ibu' => 'Ibu',
            'nomor_hp_orang_tua' => '08123456780',
            'alamat' => 'Jl. Kebon Jeruk',
            'lanah_id' => $lanah->id,
            'status' => 'aktif',
        ]);

        // Create SK associated with the Coach
        $sk = Sk::create([
            'nomor_sk' => 'SK-001',
            'tahun' => 2026,
            'coach_id' => $coach->id,
            'status' => 'aktif',
        ]);

        // 2. Perform Delete
        $response = $this->actingAs($admin)
            ->delete(route('coaches.destroy', $coach->id));

        // 3. Assertions
        $response->assertRedirect(route('coaches.index'));
        $response->assertSessionHas('success');

        // Assert all related records are deleted
        $this->assertDatabaseMissing('coaches', ['id' => $coach->id]);
        $this->assertDatabaseMissing('users', ['id' => $coachUser->id]);
        $this->assertDatabaseMissing('lanahs', ['id' => $lanah->id]);
        $this->assertDatabaseMissing('tamids', ['id' => $tamid->id]);
        $this->assertDatabaseMissing('sks', ['id' => $sk->id]);
        $this->assertDatabaseMissing('coach_lanah', [
            'coach_id' => $coach->id,
            'lanah_id' => $lanah->id,
        ]);
    }
}
