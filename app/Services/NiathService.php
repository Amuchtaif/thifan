<?php

namespace App\Services;

use App\Models\Coach;
use Exception;

class NiathService
{
    /**
     * Get list of Indonesian provinces with BPS codes.
     */
    public static function getProvinces(): array
    {
        return [
            ['code' => '11', 'name' => 'Aceh'],
            ['code' => '12', 'name' => 'Sumatera Utara'],
            ['code' => '13', 'name' => 'Sumatera Barat'],
            ['code' => '14', 'name' => 'Riau'],
            ['code' => '15', 'name' => 'Jambi'],
            ['code' => '16', 'name' => 'Sumatera Selatan'],
            ['code' => '17', 'name' => 'Bengkulu'],
            ['code' => '18', 'name' => 'Lampung'],
            ['code' => '19', 'name' => 'Kepulauan Bangka Belitung'],
            ['code' => '21', 'name' => 'Kepulauan Riau'],
            ['code' => '31', 'name' => 'DKI Jakarta'],
            ['code' => '32', 'name' => 'Jawa Barat'],
            ['code' => '33', 'name' => 'Jawa Tengah'],
            ['code' => '34', 'name' => 'DI Yogyakarta'],
            ['code' => '35', 'name' => 'Jawa Timur'],
            ['code' => '36', 'name' => 'Banten'],
            ['code' => '51', 'name' => 'Bali'],
            ['code' => '52', 'name' => 'Nusa Tenggara Barat'],
            ['code' => '53', 'name' => 'Nusa Tenggara Timur'],
            ['code' => '61', 'name' => 'Kalimantan Barat'],
            ['code' => '62', 'name' => 'Kalimantan Tengah'],
            ['code' => '63', 'name' => 'Kalimantan Selatan'],
            ['code' => '64', 'name' => 'Kalimantan Timur'],
            ['code' => '65', 'name' => 'Kalimantan Utara'],
            ['code' => '71', 'name' => 'Sulawesi Utara'],
            ['code' => '72', 'name' => 'Sulawesi Tengah'],
            ['code' => '73', 'name' => 'Sulawesi Selatan'],
            ['code' => '74', 'name' => 'Sulawesi Tenggara'],
            ['code' => '75', 'name' => 'Gorontalo'],
            ['code' => '76', 'name' => 'Sulawesi Barat'],
            ['code' => '81', 'name' => 'Maluku'],
            ['code' => '82', 'name' => 'Maluku Utara'],
            ['code' => '91', 'name' => 'Papua'],
            ['code' => '92', 'name' => 'Papua Barat'],
        ];
    }

    /**
     * Generate new NIATH code based on inputs.
     * 
     * @param string $jenisAnggota '01' (Pengurus) or '02' (Pelatih)
     * @param string $kodeProv 2-digit province code
     * @param string $tanggalLahir Birthdate (YYYY-MM-DD) or 2-digit year
     * @param string $tahunMasuk Entry year (YYYY or YY)
     * @return string Generated 10-digit NIATH code (without spaces)
     * @throws Exception
     */
    public static function generate(string $jenisAnggota, string $kodeProv, string $tanggalLahir, string $tahunMasuk): string
    {
        // 1. Parse Jenis Anggota (last digit: '01' -> '1', '02' -> '2', '03' -> '3')
        $jenisDigit = substr($jenisAnggota, -1);
        if (!in_array($jenisDigit, ['1', '2', '3'])) {
            throw new Exception('Jenis Anggota tidak valid. Pilih Pengurus (01), Pelatih (02), atau Tamid (03).');
        }

        // 2. Validate Province Code
        if (strlen($kodeProv) !== 2 || !is_numeric($kodeProv)) {
            throw new Exception('Kode Provinsi harus berupa 2 digit angka.');
        }

        // 3. Parse and Validate Birth Year
        $tahunLahirCode = '';
        if (str_contains($tanggalLahir, '-')) {
            $year = date('Y', strtotime($tanggalLahir));
            $tahunLahirCode = substr($year, -2);
        } else {
            $tahunLahirCode = substr($tanggalLahir, -2);
        }
        if (strlen($tahunLahirCode) !== 2 || !is_numeric($tahunLahirCode)) {
            throw new Exception('Tahun Lahir tidak valid.');
        }

        // 4. Parse and Validate Entry Year
        $tahunMasukCode = substr($tahunMasuk, -2);
        if (strlen($tahunMasukCode) !== 2 || !is_numeric($tahunMasukCode)) {
            throw new Exception('Tahun Masuk tidak valid.');
        }

        // 5. Query DB for existing codes to determine Next Serial Number
        $existingCodes = array_merge(
            Coach::pluck('kode_pelatih')->toArray(),
            \App\Models\Tamid::pluck('nis_internal')->toArray()
        );
        $serialNumbers = [];

        foreach ($existingCodes as $rawCode) {
            $code = str_replace(' ', '', $rawCode);
            if (strlen($code) !== 10) {
                continue;
            }

            // Must match the requested Jenis Anggota
            if ($code[0] !== $jenisDigit) {
                continue;
            }

            // Extract serial number (last 3 digits)
            $serial = intval(substr($code, 7, 3));
            $serialNumbers[] = $serial;
        }

        $nextSerial = 1;
        if ($jenisDigit === '1') {
            // Pengurus range: 1 s.d. 20
            if (count($serialNumbers) > 0) {
                $nextSerial = max($serialNumbers) + 1;
            }
            if ($nextSerial > 20) {
                throw new Exception('Batas maksimum nomor urut khusus Pengurus (20) telah terlampaui.');
            }
        } elseif ($jenisDigit === '2') {
            // Pelatih range: 21 ke atas
            if (count($serialNumbers) > 0) {
                $nextSerial = max(max($serialNumbers), 20) + 1;
            } else {
                $nextSerial = 21; // Starts at 21 for Pelatih
            }
        } else {
            // Tamid (03) range: 1 ke atas
            if (count($serialNumbers) > 0) {
                $nextSerial = max($serialNumbers) + 1;
            } else {
                $nextSerial = 1;
            }
        }

        $serialCode = str_pad($nextSerial, 3, '0', STR_PAD_LEFT);

        return $jenisDigit . $kodeProv . $tahunLahirCode . $tahunMasukCode . $serialCode;
    }
}
