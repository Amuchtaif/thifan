<?php

$dir = __DIR__ . '/database/migrations';
$files = scandir($dir);

$replacements = [
    'create_coaches_table' => <<<PHP
            \$table->id();
            \$table->string('kode_pelatih')->unique();
            \$table->string('nama_lengkap');
            \$table->string('nik')->unique();
            \$table->string('tempat_lahir');
            \$table->date('tanggal_lahir');
            \$table->string('nomor_hp');
            \$table->string('email')->unique();
            \$table->text('alamat');
            \$table->string('domisili');
            \$table->string('pendidikan_terakhir');
            \$table->string('foto')->nullable();
            \$table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            \$table->foreignId('user_id')->nullable()->constrained()->onDelete('cascade');
            \$table->timestamps();
PHP,
    'create_lanahs_table' => <<<PHP
            \$table->id();
            \$table->string('kode_lanah')->unique();
            \$table->string('nama_lanah');
            \$table->string('jenjang');
            \$table->text('keterangan')->nullable();
            \$table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            \$table->timestamps();
PHP,
    'create_tamids_table' => <<<PHP
            \$table->id();
            \$table->string('nis_internal')->unique();
            \$table->string('nama_lengkap');
            \$table->enum('jenis_kelamin', ['L', 'P']);
            \$table->string('tempat_lahir');
            \$table->date('tanggal_lahir');
            \$table->string('nama_ayah');
            \$table->string('nama_ibu');
            \$table->string('nomor_hp_orang_tua');
            \$table->text('alamat');
            \$table->foreignId('lanah_id')->constrained()->onDelete('restrict');
            \$table->enum('status', ['aktif', 'nonaktif', 'alumni'])->default('aktif');
            \$table->timestamps();
PHP,
    'create_sks_table' => <<<PHP
            \$table->id();
            \$table->string('nomor_sk')->unique();
            \$table->year('tahun');
            \$table->foreignId('coach_id')->constrained()->onDelete('cascade');
            \$table->json('daftar_lanah')->nullable();
            \$table->date('tanggal_terbit')->nullable();
            \$table->date('masa_berlaku_mulai')->nullable();
            \$table->date('masa_berlaku_selesai')->nullable();
            \$table->enum('status', ['draft', 'menunggu_approval', 'disetujui', 'sk_terbit', 'aktif'])->default('draft');
            \$table->timestamps();
PHP,
    'create_uniform_products_table' => <<<PHP
            \$table->id();
            \$table->string('nama_produk');
            \$table->string('kategori');
            \$table->decimal('harga', 10, 2);
            \$table->enum('status', ['aktif', 'nonaktif'])->default('aktif');
            \$table->timestamps();
PHP,
    'create_uniform_orders_table' => <<<PHP
            \$table->id();
            \$table->string('nomor_pesanan')->unique();
            \$table->foreignId('coach_id')->constrained()->onDelete('cascade');
            \$table->date('tanggal_pesan');
            \$table->integer('total_item');
            \$table->decimal('total_nominal', 12, 2);
            \$table->enum('status', ['draft', 'menunggu_approval', 'disetujui', 'diproses', 'selesai', 'ditolak'])->default('draft');
            \$table->json('order_details');
            \$table->timestamps();
PHP
];

foreach ($files as $file) {
    if (strpos($file, '.php') === false) continue;
    
    foreach ($replacements as $key => $replace) {
        if (strpos($file, $key) !== false) {
            $content = file_get_contents($dir . '/' . $file);
            $pattern = "/\$table->id\(\);\s+\$table->timestamps\(\);/s";
            $newContent = preg_replace($pattern, $replace, $content);
            file_put_contents($dir . '/' . $file, $newContent);
            echo "Updated $file\n";
        }
    }
}
