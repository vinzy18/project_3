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
        Schema::create('detail_kalibrasi_request', function (Blueprint $table) {
            $table->id();
            $table->string('nama_alat');
            $table->integer('id_alat');
            $table->integer('ticket_id');
            $table->string('merk_alat')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('lokasi_alat')->nullable();
            $table->string('nama_ruang_alat')->nullable();
            $table->string('lokasi_pengerjaan')->nullable();
            $table->text('attecment_alat')->nullable();
            $table->integer('state_proses')->nullable();
            $table->string('certificate_no')->nullable();
            $table->date('calibration_date')->nullable();
            $table->date('next_calibration_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_kalibrasi_request');
    }
};
