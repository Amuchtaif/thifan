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
        Schema::create('trainer_registrations', function (Blueprint $table) {
            $table->id();
            $table->string('nama_lengkap');
            $table->string('tempat_lahir');
            $table->date('tanggal_lahir');
            $table->string('jenis_kelamin');
            $table->string('whatsapp')->unique();
            $table->string('email')->unique();
            $table->text('alamat_lengkap');
            $table->string('domisili');
            $table->string('pendidikan_terakhir');
            $table->string('pekerjaan');
            $table->text('pengalaman_mengajar');
            $table->string('hafalan_quran');
            $table->string('kemampuan_tahsin');
            $table->json('lanah_diminati');
            $table->text('motivasi');
            $table->string('foto_diri');
            $table->string('ktp');
            $table->string('cv')->nullable();
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('trainer_registrations');
    }
};
