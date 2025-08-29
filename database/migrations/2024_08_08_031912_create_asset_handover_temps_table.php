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
        Schema::create('asset_handover_temp', function (Blueprint $table) {
            $table->id();
            $table->string('asset_name')->nullable();
            $table->unsignedBigInteger('asset_id')->nullable();
            $table->string('asset_number')->nullable();
            $table->string('attribute')->nullable();
            $table->string('manufacturer')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('version_product')->nullable();
            $table->string('asset_status')->nullable();
            $table->unsignedBigInteger('employee_id')->nullable();
            $table->string('employee_nik')->nullable();
            $table->unsignedBigInteger('department_id')->nullable();
            $table->string('project')->nullable();
            $table->string('asset_location_name')->nullable();
            $table->date('date_asset')->nullable();
            $table->string('item_name')->nullable();
            $table->string('item_id')->nullable() ;
            $table->integer('qty')->nullable();
            $table->string('type')->nullable();
            $table->string('category_item_name')->nullable();
            $table->string('operation')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_handover_temps');
    }
};
