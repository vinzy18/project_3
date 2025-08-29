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
        Schema::table('ticket_mdc', function (Blueprint $table) {
            $table->string('requestor_name')->nullable();
            $table->integer('severity_id')->nullable();
            $table->integer('id_alat')->nullable();
            $table->string('case_text')->nullable();
            $table->text('description')->nullable();
            $table->string('assign_by')->nullable();
            $table->integer('response_time')->nullable();
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();
            $table->integer('progress')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_mdc', function (Blueprint $table) {
            //
        });
    }
};