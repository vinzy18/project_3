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
        Schema::table('asset_handover_pic', function (Blueprint $table) {
            $table->string('ownership_status')->nullable();
            $table->string('asset_status')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_handover_pic', function (Blueprint $table) {
            //
        });
    }
};
