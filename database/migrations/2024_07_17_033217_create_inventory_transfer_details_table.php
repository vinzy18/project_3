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
        Schema::create('inventory_transfer_details', function (Blueprint $table) {
            $table->id();
            $table->integer('header_id')->nullable();
            $table->integer('item_id')->nullable();
            $table->string('item_name')->nullable();
            $table->integer('qty')->nullable();
            $table->string('created_by')->nullable();
            $table->string('gudang')->nullable();
            $table->timestamps();

            $table->foreign('header_id')->references('id')->on('inventory_transfer_header')->onDelete('cascade');
            $table->foreign('item_id')->references('id')->on('master_item_ict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_transfer_details');
    }
};