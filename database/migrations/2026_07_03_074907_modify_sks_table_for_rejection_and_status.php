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
        Schema::table('sks', function (Blueprint $table) {
            // Change status to string to support more statuses flexibly
            $table->string('status')->default('draft')->change();
            $table->text('catatan_penolakan')->nullable()->after('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('sks', function (Blueprint $table) {
            $table->dropColumn('catatan_penolakan');
        });
    }
};
