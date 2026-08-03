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
        Schema::table('uniform_products', function (Blueprint $table) {
            $table->json('stok_per_ukuran')->nullable()->after('harga');
        });

        // Initialize default stock per size for existing products
        $products = DB::table('uniform_products')->get();
        foreach ($products as $product) {
            $totalStok = (int) $product->stok;
            $portion = (int) floor($totalStok / 6);
            $remainder = $totalStok % 6;

            $stokMap = [
                'XS' => $portion,
                'S'  => $portion,
                'M'  => $portion + $remainder,
                'L'  => $portion,
                'XL' => $portion,
                'XXL'=> $portion,
            ];

            DB::table('uniform_products')
                ->where('id', $product->id)
                ->update(['stok_per_ukuran' => json_encode($stokMap)]);
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('uniform_products', function (Blueprint $table) {
            $table->dropColumn('stok_per_ukuran');
        });
    }
};
