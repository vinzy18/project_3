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
        Schema::create('asset_handover_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('form_id')->nullable();
            $table->string('form_number')->nullable();
            $table->unsignedBigInteger('asset_id');
            $table->string('asset_code')->nullable();
            $table->string('asset_name')->nullable();
            $table->string('asset_status')->nullable();
            $table->string('attribute')->nullable();
            $table->string('manufacturer')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('version_product')->nullable();
            $table->string('location')->nullable();
            $table->string('own_by')->nullable();
            $table->string('ownership_status')->nullable();
            $table->string('employee_nik')->nullable();
            $table->string('deliver_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_handover_details');
    }
};
