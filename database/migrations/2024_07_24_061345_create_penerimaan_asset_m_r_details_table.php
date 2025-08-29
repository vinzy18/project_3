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
        Schema::create('penerimaan_asset_detail', function (Blueprint $table) {
            $table->id();
            $table->integer('header_id')->nullable();
            $table->integer('detail_id')->nullable();
            $table->integer('mr_id')->nullable();
            $table->string('mr_number')->nullable();
            $table->text('description')->nullable();
            $table->string('fix_asset_number')->nullable();
            $table->string('fix_asset_name')->nullable();
            $table->integer('category_item_id')->nullable();
            $table->string('category_item_name')->nullable();
            $table->integer('item_manufacture_id')->nullable();
            $table->string('manufacture_name')->nullable();
            $table->integer('qty_item')->nullable();
            $table->string('uom')->nullable();
            $table->integer('project_id')->nullable();
            $table->string('project_code')->nullable();
            $table->string('project_name')->nullable();
            $table->date('date_required')->nullable();
            $table->integer('asset_department_id')->nullable();
            $table->string('asset_department_name')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penerimaan_asset_detail');
    }
};