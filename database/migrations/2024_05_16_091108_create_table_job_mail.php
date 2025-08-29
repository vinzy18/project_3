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
        Schema::create('job_mail', function (Blueprint $table) {
            $table->id();
            $table->string('mail_from')->nullable();
            $table->string('mail_to')->nullable();
            $table->string('subject_mail')->nullable();
            $table->text('description_mail')->nullable();
            $table->string('mail_type')->nullable();
            $table->string('status_sent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_mail');
    }
};