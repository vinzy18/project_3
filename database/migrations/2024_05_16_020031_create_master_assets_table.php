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
        Schema::create('master_assets', function (Blueprint $table) {
            $table->id();
            $table->integer('mpcore_id');
            $table->string('code_asset')->nullable();
            $table->string('no_asset_sap')->nullable();
            $table->string('no_inventory')->nullable();
            $table->string('nama_alat')->nullable();
            $table->string('merk')->nullable();
            $table->string('tipe')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('lokasi')->nullable();
            $table->date('tgl_beli')->nullable();
            $table->date('tgl_kalibrasi')->nullable();
            $table->string('supplier')->nullable();
            $table->text('kondisi')->nullable();
            $table->date('tgl_exp_kalibrasi')->nullable();
            $table->string('category')->nullable();
            $table->string('perlu_kalibrasi')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_assets');
    }
};