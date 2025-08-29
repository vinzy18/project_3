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
        Schema::table('ict_request_form', function (Blueprint $table) {
            DB::statement('ALTER TABLE ict_request_form ALTER COLUMN other_information TYPE TEXT USING other_information::text');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ict_request_form', function (Blueprint $table) {
            //
        });
    }
};
