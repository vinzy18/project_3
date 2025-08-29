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
        Schema::create('disposal_asset_details', function (Blueprint $table) {
            $table->id();
            $table->integer('disposal_id')->nullable();
            $table->string('description')->nullable();
            $table->integer('asset_id')->nullable();
            $table->string('year_of_purchase')->nullable();
            $table->string('book_value')->nullable();
            $table->string('status_disposal')->nullable();
            $table->string('photo_asset')->nullable();
            $table->string('asset_condition')->nullable();
            $table->string('created_by')->nullable();
            $table->string('created_date')->nullable();

            $table->foreign('disposal_id')->references('id')->on('disposal_assets')->onDelete('cascade');
            $table->foreign('asset_id')->references('id')->on('fix_assets_master')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disposal_asset_item_details');
    }
};
