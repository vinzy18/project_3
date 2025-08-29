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
        Schema::create('fix_assets_master', function (Blueprint $table) {
            $table->id();
            $table->string('fix_asset_number')->nullable();
            $table->string('fix_asset_name')->nullable();
            $table->integer('category_item_id')->nullable();
            $table->string('category_item_name')->nullable();
            $table->integer('item_manufacture_id')->nullable();
            $table->string('manufacture_name')->nullable();
            $table->string('merk')->nullable();
            $table->string('type')->nullable();
            $table->integer('asset_department_id')->nullable();
            $table->string('asset_department_name')->nullable();
            $table->integer('asset_location_id')->nullable();
            $table->string('asset_location_name')->nullable();
            $table->string('asset_status')->nullable();
            $table->string('asset_condition')->nullable();
            $table->string('serial_number')->nullable();
            $table->string('inventory_number')->nullable();
            $table->string('warranty_period')->nullable();
            $table->date('warranty_start_date')->nullable();
            $table->date('warranty_end_date')->nullable();
            $table->string('calibration')->nullable();
            $table->date('last_calibration_date')->nullable();
            $table->date('next_calibration_date')->nullable();
            $table->string('supplier_name')->nullable();
            $table->integer('mr_id')->nullable();
            $table->string('mr_number')->nullable();
            $table->integer('receive_id')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fix_assets_master');
    }
};