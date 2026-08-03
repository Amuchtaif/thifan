<?php

namespace Tests\Unit;

use Tests\TestCase;
use App\Services\NiathService;
use App\Models\Coach;
use Illuminate\Foundation\Testing\RefreshDatabase;

class NiathTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test generating Pengurus NIATH formatting and incremental serial numbers.
     */
    public function test_generate_pengurus_niath(): void
    {
        // Generate first Pengurus NIATH
        // Jenis = 01 (Pengurus)
        // Prov = 32 (Jawa Barat)
        // Birthdate = 1998-09-02 (Year 98)
        // Entry Year = 2026 (Year 26)
        $niath1 = NiathService::generate('01', '32', '1998-09-02', '2026');
        $this->assertEquals('1329826001', $niath1);

        // Save a coach with this code to database
        Coach::create([
            'kode_pelatih' => $niath1,
            'nama_lengkap' => 'Pengurus Satu',
            'nik' => '3201010101010001',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '1998-09-02',
            'nomor_hp' => '081234567890',
            'email' => 'pengurus1@thifan.com',
            'alamat' => 'Jl. Bandung No. 1',
            'domisili' => 'Bandung',
            'pendidikan_terakhir' => 'S1',
            'status' => 'aktif'
        ]);

        // Generate second Pengurus NIATH (should increment to 002)
        $niath2 = NiathService::generate('01', '32', '1998-09-02', '2026');
        $this->assertEquals('1329826002', $niath2);
    }

    /**
     * Test generating Pelatih NIATH formatting and incremental serial numbers starting from 021.
     */
    public function test_generate_pelatih_niath(): void
    {
        // Generate first Pelatih NIATH
        // Jenis = 02 (Pelatih)
        // Prov = 33 (Jawa Tengah)
        // Birthdate = 1997-09-26 (Year 97)
        // Entry Year = 2026 (Year 26)
        $niath1 = NiathService::generate('02', '33', '1997-09-26', '2026');
        $this->assertEquals('2339726021', $niath1);

        // Save a coach with this code to database
        Coach::create([
            'kode_pelatih' => $niath1,
            'nama_lengkap' => 'Pelatih Satu',
            'nik' => '3301010101010001',
            'tempat_lahir' => 'Semarang',
            'tanggal_lahir' => '1997-09-26',
            'nomor_hp' => '081234567891',
            'email' => 'pelatih1@thifan.com',
            'alamat' => 'Jl. Semarang No. 1',
            'domisili' => 'Semarang',
            'pendidikan_terakhir' => 'D3',
            'status' => 'aktif'
        ]);

        // Generate second Pelatih NIATH (should increment to 022)
        $niath2 = NiathService::generate('02', '33', '1997-09-26', '2026');
        $this->assertEquals('2339726022', $niath2);
    }

    /**
     * Test Pengurus max serial number limit.
     */
    public function test_pengurus_max_limit_exception(): void
    {
        // Seed 20 Pengurus coaches in the database
        for ($i = 1; $i <= 20; $i++) {
            $serial = str_pad($i, 3, '0', STR_PAD_LEFT);
            Coach::create([
                'kode_pelatih' => "1329826{$serial}",
                'nama_lengkap' => "Pengurus {$i}",
                'nik' => "32010101010100{$serial}",
                'tempat_lahir' => 'Bandung',
                'tanggal_lahir' => '1998-09-02',
                'nomor_hp' => '081234567890',
                'email' => "pengurus{$i}@thifan.com",
                'alamat' => 'Jl. Bandung',
                'domisili' => 'Bandung',
                'pendidikan_terakhir' => 'S1',
                'status' => 'aktif'
            ]);
        }

        // Generating the 21st Pengurus NIATH should throw an exception
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Batas maksimum nomor urut khusus Pengurus (20) telah terlampaui.');
        
        NiathService::generate('01', '32', '1998-09-02', '2026');
    }
}
