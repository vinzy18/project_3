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
        Schema::table('disposal_asset_details', function (Blueprint $table) {
            $table->string('surat_perintah_sold_number')->nullable();
            $table->string('surat_perintah_destroy_number')->nullable();
            $table->string('berita_acara_sold_number')->nullable();
            $table->string('berita_acara_destroy_number')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('disposal_asset_details', function (Blueprint $table) {
            //
        });
    }
};
