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
        Schema::table('disposal_assets', function (Blueprint $table) {
            $table->date('surat_perintah_penjualan_released')->nullable();
            $table->date('surat_perintah_pemusnahan_released')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('disposal_assets', function (Blueprint $table) {
            //
        });
    }
};
