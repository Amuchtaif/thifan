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
        Schema::create('sks', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_sk')->unique();
            $table->year('tahun');
            $table->foreignId('coach_id')->constrained()->onDelete('cascade');
            $table->json('daftar_lanah')->nullable();
            $table->date('tanggal_terbit')->nullable();
            $table->date('masa_berlaku_mulai')->nullable();
            $table->date('masa_berlaku_selesai')->nullable();
            $table->enum('status', ['draft', 'menunggu_approval', 'disetujui', 'sk_terbit', 'aktif'])->default('draft');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sks');
    }
};
