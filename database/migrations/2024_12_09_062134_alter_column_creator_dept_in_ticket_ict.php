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
        Schema::table('ticket_ict', function (Blueprint $table) {
            DB::statement('ALTER TABLE ticket_ict ALTER COLUMN creator_dept TYPE INTEGER USING creator_dept::integer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_ict', function (Blueprint $table) {
            DB::statement('ALTER TABLE ticket_ict ALTER COLUMN creator_dept TYPE VARCHAR USING creator_dept::varchar');
        });
    }
};
