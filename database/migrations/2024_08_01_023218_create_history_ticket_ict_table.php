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
        Schema::create('history_ticket_ict', function (Blueprint $table) {
            $table->id();
            $table->integer('ticket_id');
            $table->string('subject_ticket')->nullable();
            $table->text('description')->nullable();
            $table->integer('status_id')->nullable();
            $table->integer('last_progress')->nullable();
            $table->integer('creator_id')->nullable();
            $table->string('creator_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('history_ticket_ict');
    }
};
