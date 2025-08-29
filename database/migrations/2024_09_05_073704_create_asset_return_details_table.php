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
        Schema::create('asset_return_details', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('form_id')->nullable();
            $table->string('form_number')->nullable();
            $table->unsignedBigInteger('asset_id');
            $table->string('asset_code')->nullable();
            $table->string('asset_name')->nullable();
            $table->string('asset_status')->nullable();
            $table->string('attribute')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('location')->nullable();
            $table->string('returning_status')->nullable();
            $table->string('employee_owner')->nullable();
            $table->string('employee_nik')->nullable();
            $table->string('return_by')->nullable();
            $table->string('return_nik')->nullable();
            $table->string('receive_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_return_details');
    }
};
