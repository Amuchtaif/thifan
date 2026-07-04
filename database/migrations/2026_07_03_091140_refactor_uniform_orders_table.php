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
        Schema::table('uniform_orders', function (Blueprint $table) {
            // Drop foreign key and column
            $table->dropForeign(['tamid_id']);
            $table->dropColumn('tamid_id');
            
            // Drop columns
            $table->dropColumn(['ukuran', 'jumlah']);
            
            // Add coach_id and rekap_ukuran
            $table->foreignId('coach_id')->after('nomor_pesanan')->constrained()->onDelete('cascade');
            $table->json('rekap_ukuran')->after('uniform_product_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('uniform_orders', function (Blueprint $table) {
            $table->dropForeign(['coach_id']);
            $table->dropColumn('coach_id');
            $table->dropColumn('rekap_ukuran');
            
            $table->foreignId('tamid_id')->after('nomor_pesanan')->constrained()->onDelete('cascade');
            $table->string('ukuran')->after('uniform_product_id');
            $table->integer('jumlah')->after('ukuran');
        });
    }
};
