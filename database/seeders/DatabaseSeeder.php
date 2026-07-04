<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        \App\Models\User::create([
            'name' => 'Super Admin',
            'email' => 'admin@thifan.com',
            'password' => \Illuminate\Support\Facades\Hash::make('password'),
            'role' => 'super_admin'
        ]);

        $faker = \Faker\Factory::create('id_ID');

        // Create Coaches
        $coaches = [];
        for ($i = 1; $i <= 5; $i++) {
            $coaches[] = \App\Models\Coach::create([
                'kode_pelatih' => 'PLT-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'nama_lengkap' => $faker->name,
                'nik' => $faker->nik,
                'tempat_lahir' => $faker->city,
                'tanggal_lahir' => $faker->date('1990-12-31'),
                'nomor_hp' => $faker->phoneNumber,
                'email' => $faker->unique()->safeEmail,
                'alamat' => $faker->address,
                'domisili' => $faker->city,
                'pendidikan_terakhir' => $faker->randomElement(['SMA', 'D3', 'S1', 'S2']),
                'status' => 'aktif'
            ]);
        }

        // Create Lanahs
        $lanahs = [];
        for ($i = 1; $i <= 5; $i++) {
            $lanahs[] = \App\Models\Lanah::create([
                'kode_lanah' => 'LNH-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'nama_lanah' => 'Lanah ' . $faker->city,
                'jenjang' => $faker->randomElement(['SD', 'SMP', 'SMA', 'Umum']),
                'keterangan' => 'Dummy lanah',
                'status' => 'aktif'
            ]);
        }

        // Attach Coaches to Lanahs
        foreach ($coaches as $coach) {
            $coach->lanahs()->attach($faker->randomElements(collect($lanahs)->pluck('id')->toArray(), 2));
        }

        // Create Tamids
        $tamids = [];
        foreach ($lanahs as $lanah) {
            for ($i = 1; $i <= 10; $i++) {
                $tamids[] = \App\Models\Tamid::create([
                    'nis_internal' => 'NIS-' . $lanah->id . '-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                    'nama_lengkap' => $faker->name,
                    'jenis_kelamin' => $faker->randomElement(['L', 'P']),
                    'tempat_lahir' => $faker->city,
                    'tanggal_lahir' => $faker->date('2010-12-31'),
                    'nama_ayah' => $faker->name('male'),
                    'nama_ibu' => $faker->name('female'),
                    'nomor_hp_orang_tua' => $faker->phoneNumber,
                    'alamat' => $faker->address,
                    'lanah_id' => $lanah->id,
                    'status' => 'aktif'
                ]);
            }
        }

        // Create SKs
        foreach ($coaches as $index => $coach) {
            \App\Models\Sk::create([
                'nomor_sk' => 'SK-' . date('Y') . '-' . str_pad($index + 1, 3, '0', STR_PAD_LEFT),
                'tahun' => date('Y'),
                'coach_id' => $coach->id,
                'daftar_lanah' => $coach->lanahs->pluck('nama_lanah')->toArray(),
                'tanggal_terbit' => now(),
                'masa_berlaku_mulai' => now(),
                'masa_berlaku_selesai' => now()->addYears(2),
                'status' => 'aktif'
            ]);
        }

        // Create Uniform Products
        $products = [];
        $kategori = ['Kaos', 'Celana', 'Sabuk'];
        foreach ($kategori as $kat) {
            $products[] = \App\Models\UniformProduct::create([
                'nama_produk' => $kat . ' Latihan Thifan',
                'kategori' => $kat,
                'harga' => $faker->randomElement([50000, 100000, 150000]),
                'stok' => 50,
                'deskripsi' => 'Bahan berkualitas',
                'status' => 'tersedia'
            ]);
        }

        // Create Uniform Orders
        for ($i = 1; $i <= 10; $i++) {
            $tamid = $faker->randomElement($tamids);
            $product = $faker->randomElement($products);
            $jumlah = $faker->numberBetween(1, 3);
            
            \App\Models\UniformOrder::create([
                'nomor_pesanan' => 'ORD-' . date('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'tamid_id' => $tamid->id,
                'uniform_product_id' => $product->id,
                'ukuran' => $faker->randomElement(['S', 'M', 'L', 'XL']),
                'jumlah' => $jumlah,
                'total_harga' => $product->harga * $jumlah,
                'status_pembayaran' => $faker->randomElement(['belum_bayar', 'lunas']),
                'status_pesanan' => $faker->randomElement(['menunggu_pembayaran', 'diproses', 'selesai'])
            ]);
        }
    }
}
