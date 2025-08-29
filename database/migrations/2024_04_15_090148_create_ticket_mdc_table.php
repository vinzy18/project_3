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
        Schema::create('ticket_mdc', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number');
            $table->string('department');
            $table->string('lokasi');
            $table->string('status');
            $table->string('category');
            $table->string('alat')->nullable();
            $table->string('merk')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('case')->nullable();
            $table->string('subject');
            $table->string('from');
            $table->string('to')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_mdc');
    }
};