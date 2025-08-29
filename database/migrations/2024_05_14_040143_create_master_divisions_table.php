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
        Schema::create('master_division', function (Blueprint $table) {
            $table->id();
            $table->integer('hris_id');
            $table->string('nama_divisi')->nullable();
            $table->text('lokasi')->nullable();
            $table->integer('id_kepala_divisi')->nullable();
            $table->string('nama_kepala_divisi')->nullable();
            $table->text('description')->nullable();
            $table->text('e_sign')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_division');
    }
};