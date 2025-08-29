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
            DB::statement('ALTER TABLE ict_request_form ALTER COLUMN approve_superior_1_date TYPE DATE USING approve_superior_1_date::date');
            DB::statement('ALTER TABLE ict_request_form ALTER COLUMN approve_superior_2_date TYPE DATE USING approve_superior_2_date::date');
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
