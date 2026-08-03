<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('tamids', function (Blueprint $table) {
            $table->string('nama_orang_tua')->nullable()->after('tanggal_lahir');
            $table->string('nama_ayah')->nullable()->change();
            $table->string('nama_ibu')->nullable()->change();
        });

        // Copy existing data from nama_ayah to nama_orang_tua if available
        DB::table('tamids')->get()->each(function ($tamid) {
            $parentName = $tamid->nama_ayah ?: $tamid->nama_ibu ?: '-';
            DB::table('tamids')->where('id', $tamid->id)->update([
                'nama_orang_tua' => $parentName
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tamids', function (Blueprint $table) {
            $table->dropColumn('nama_orang_tua');
            $table->string('nama_ayah')->nullable(false)->change();
            $table->string('nama_ibu')->nullable(false)->change();
        });
    }
};
