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
        Schema::create('service_report_mdc', function (Blueprint $table) {
            $table->id();
            $table->integer('ticket_id')->nullable();
            $table->text('analysis')->nullable();
            $table->text('action_plan')->nullable();
            $table->string('kategori_kerusakan')->nullable();
            $table->string('penyebab_kerusakan')->nullable();
            $table->string('penyebab_kerusakan_lainnya')->nullable();
            $table->string('hasil_perbaikan')->nullable();
            $table->string('status')->nullable();
            $table->integer('teknisi_id')->nullable();
            $table->string('teknisi_name')->nullable();
            $table->text('teknisi_ttd')->nullable();
            $table->integer('user_id')->nullable();
            $table->string('user_name')->nullable();
            $table->text('user_ttd')->nullable();
            $table->string('pic_name')->nullable();
            $table->text('pic_ttd')->nullable();
            $table->string('vendor_name')->nullable();
            $table->text('vendor_ttd')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('service_report_mdc');
    }
};