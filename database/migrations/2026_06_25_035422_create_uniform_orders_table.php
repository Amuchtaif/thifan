<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('uniform_orders', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_pesanan')->unique();
            $table->foreignId('tamid_id')->constrained()->onDelete('cascade');
            $table->foreignId('uniform_product_id')->constrained()->onDelete('cascade');
            $table->string('ukuran');
            $table->integer('jumlah');
            $table->decimal('total_harga', 10, 2);
            $table->enum('status_pembayaran', ['belum_bayar', 'cicilan', 'lunas'])->default('belum_bayar');
            $table->enum('status_pesanan', ['menunggu_pembayaran', 'diproses', 'dikirim', 'selesai', 'dibatalkan'])->default('menunggu_pembayaran');
            $table->string('bukti_pembayaran')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('uniform_orders');
    }
};
