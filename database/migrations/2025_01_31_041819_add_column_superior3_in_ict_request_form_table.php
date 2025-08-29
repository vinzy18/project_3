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
            $table->integer('status_approve_superior_3')->nullable();
            $table->string('approve_superior_3_by')->nullable();
            $table->string('approve_superior_3_name')->nullable();
            $table->date('approve_superior_3_date')->nullable();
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
