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
        $coachNames = [
            'Ust Pupu marfudin',
            'Ust Topik',
            'Ust Irwan',
            'Ust Faiz',
            'Ust Toharoh',
            'Abah John',
            'Ust Musa',
            'Ust Habib',
            'Ust Aby Satria',
            'Shohib',
            'Sajjad',
            'Andi',
            'Imam',
            'haikal',
            'Ali Yahya',
            'Salman',
            'Furaihan',
            'Naufal',
            'Noval',
            'Amir',
            'Ali Akbar',
            'Adam',
            'Abdurrohman',
            'Hanif Jeh',
            'Hanif Arsaja',
            'Toriq',
            'Zaidan',
        ];

        $coaches = [];
        foreach ($coachNames as $index => $name) {
            $i = $index + 1;
            $slugName = \Illuminate\Support\Str::slug($name);
            $email = $slugName . '@thifan.or.id';

            $user = \App\Models\User::create([
                'name' => $name,
                'email' => $email,
                'password' => \Illuminate\Support\Facades\Hash::make('password'),
                'role' => 'pelatih'
            ]);

            $coaches[] = \App\Models\Coach::create([
                'kode_pelatih' => 'PLT-' . str_pad($i, 3, '0', STR_PAD_LEFT),
                'nama_lengkap' => $name,
                'nik' => $faker->nik,
                'tempat_lahir' => $faker->city,
                'tanggal_lahir' => $faker->date('1990-12-31'),
                'nomor_hp' => $faker->phoneNumber,
                'email' => $email,
                'alamat' => $faker->address,
                'domisili' => $faker->city,
                'pendidikan_terakhir' => $faker->randomElement(['SMA', 'D3', 'S1', 'S2']),
                'tingkatan' => $faker->randomElement(['Fuen', 'Loin houkun', 'Kotlu', 'Tureiyt', 'Konlut', 'Fuenloin', 'Tawgi kotlu', 'Fun tureiyt', 'Konlut fuen konlut', 'Fun fuen fun', 'Tughi onlu tughi']),
                'status' => 'aktif',
                'user_id' => $user->id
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
            $stokMap = [
                'XS' => 10,
                'S'  => 10,
                'M'  => 15,
                'L'  => 15,
                'XL' => 10,
                'XXL'=> 5,
            ];
            $products[] = \App\Models\UniformProduct::create([
                'nama_produk' => $kat . ' Latihan Thifan',
                'kategori' => $kat,
                'harga' => $faker->randomElement([50000, 100000, 150000]),
                'stok_per_ukuran' => $stokMap,
                'stok' => array_sum($stokMap),
                'deskripsi' => 'Bahan berkualitas',
                'status' => 'tersedia'
            ]);
        }

        // Create Uniform Orders
        for ($i = 1; $i <= 10; $i++) {
            $coach = $faker->randomElement($coaches);
            $product = $faker->randomElement($products);
            $qtyS = $faker->numberBetween(0, 2);
            $qtyM = $faker->numberBetween(0, 2);
            $qtyL = $faker->numberBetween(0, 2);
            $qtyXL = $faker->numberBetween(1, 2);
            $totalQty = $qtyS + $qtyM + $qtyL + $qtyXL;
            
            \App\Models\UniformOrder::create([
                'nomor_pesanan' => 'ORD-' . date('Ymd') . '-' . str_pad($i, 4, '0', STR_PAD_LEFT),
                'coach_id' => $coach->id,
                'uniform_product_id' => $product->id,
                'rekap_ukuran' => [
                    'S' => $qtyS,
                    'M' => $qtyM,
                    'L' => $qtyL,
                    'XL' => $qtyXL
                ],
                'total_harga' => $product->harga * $totalQty,
                'status_pembayaran' => $faker->randomElement(['belum_bayar', 'lunas']),
                'status_pesanan' => $faker->randomElement(['menunggu_pembayaran', 'diproses', 'selesai'])
            ]);
        }
    }
}
