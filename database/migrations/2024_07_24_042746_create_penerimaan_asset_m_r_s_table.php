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
        Schema::create('penerimaan_asset_header', function (Blueprint $table) {
            $table->id();
            $table->string('receive_number')->nullable();
            $table->integer('mr_id')->nullable();
            $table->string('mr_number')->nullable();
            $table->string('mr_type')->nullable();
            $table->string('fix_asset_id')->nullable();
            $table->string('requester')->nullable();
            $table->integer('requester_id')->nullable();
            $table->string('requester_name')->nullable();
            $table->string('purchase_type')->nullable();
            $table->integer('department_request_id')->nullable();
            $table->string('department_request_name')->nullable();
            $table->string('branch')->nullable();
            $table->date('mr_date')->nullable();
            $table->string('item_service_type')->nullable();
            $table->string('item_class_id')->nullable();
            $table->string('item_class_name')->nullable();
            $table->text('description')->nullable();
            $table->integer('asset_department_id')->nullable();
            $table->string('asset_department_name')->nullable();
            $table->string('status')->nullable();
            $table->date('receive_date')->nullable();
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
        Schema::dropIfExists('penerimaan_asset_mr');
    }
};