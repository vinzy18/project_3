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
        Schema::table('handover_assets', function (Blueprint $table) {
            $table->string('manager_dept')->nullable();
            $table->string('manager_dept_id')->nullable();
            $table->string('manager_dept_sign')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('handover_assets', function (Blueprint $table) {
            //
        });
    }
};
