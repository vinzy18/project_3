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
        Schema::create('ticket_ict', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number');
            $table->integer('status_id');
            $table->integer('category_id');
            $table->integer('subcategory_id');
            $table->integer('case_id')->nullable();
            $table->integer('ict_severity_id');
            $table->string('creator_id')->nullable();
            $table->string('creator_name')->nullable();
            $table->string('creator_dept')->nullable();
            $table->string('assign_to')->nullable();
            $table->string('assign_by')->nullable();
            $table->string('subject')->nullable();
            $table->text('description')->nullable();
            $table->integer('response_time')->nullable();
            $table->timestamp('response_date')->nullable();
            $table->string('transfer_from')->nullable();
            $table->timestamp('assign_time')->nullable();
            $table->timestamp('reassign_time')->nullable();
            $table->timestamp('start_time')->nullable();
            $table->timestamp('end_time')->nullable();
            $table->timestamp('hold_time')->nullable();
            $table->timestamp('resume_time')->nullable();
            $table->string('status_response')->nullable();
            $table->string('status_resolve')->nullable();
            $table->timestamp('resolve_date')->nullable();
            $table->integer('progress')->nullable();
            $table->string('ticket_type')->nullable();
            $table->integer('asset_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_ict');
    }
};