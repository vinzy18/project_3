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
        Schema::table('job_mail', function (Blueprint $table) {
            $table->integer('ticket_id')->nullable();
            $table->integer('status_id')->nullable();
            $table->string('cc_to')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('job_mail', function (Blueprint $table) {
            //
        });
    }
};