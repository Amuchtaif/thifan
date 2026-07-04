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
        Schema::table('trainer_registrations', function (Blueprint $table) {
            $table->string('niat_nik')->nullable();
            $table->integer('tahun_latihan')->nullable();
            $table->string('tingkatan')->nullable();
            $table->json('lanah')->nullable();

            // Jadikan kolom lama nullable agar data yang tidak diisi pendaftar tidak error
            $table->string('jenis_kelamin')->nullable()->change();
            $table->string('whatsapp')->nullable()->change();
            $table->string('email')->nullable()->change();
            $table->text('alamat_lengkap')->nullable()->change();
            $table->string('pendidikan_terakhir')->nullable()->change();
            $table->string('pekerjaan')->nullable()->change();
            $table->text('pengalaman_mengajar')->nullable()->change();
            $table->string('hafalan_quran')->nullable()->change();
            $table->string('kemampuan_tahsin')->nullable()->change();
            $table->json('lanah_diminati')->nullable()->change();
            $table->text('motivasi')->nullable()->change();
            $table->string('foto_diri')->nullable()->change();
            $table->string('ktp')->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('trainer_registrations', function (Blueprint $table) {
            $table->dropColumn(['niat_nik', 'tahun_latihan', 'tingkatan', 'lanah']);
        });
    }
};
