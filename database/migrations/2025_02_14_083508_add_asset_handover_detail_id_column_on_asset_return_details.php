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
        Schema::table('asset_return_details', function (Blueprint $table) {
            $table->unsignedBigInteger('asset_handover_detail_id')->nullable();
        });

        Schema::table('asset_return_pic', function (Blueprint $table) {
            $table->unsignedBigInteger('asset_handover_pic_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_return_details', function (Blueprint $table) {
            //
        });
    }
};
