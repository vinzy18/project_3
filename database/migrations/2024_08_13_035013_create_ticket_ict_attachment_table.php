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
        Schema::create('ticket_ict_attachment', function (Blueprint $table) {
            $table->id();
            $table->integer('ticket_id')->nullable();
            $table->text('attachment_img')->nullable();
            $table->string('attachment_ext')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_ict_attachment');
    }
};
