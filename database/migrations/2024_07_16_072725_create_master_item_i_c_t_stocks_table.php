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
        Schema::create('master_item_ict_stock', function (Blueprint $table) {
            $table->id();
            $table->string('activity_type')->nullable();
            $table->integer('item_id')->nullable();
            $table->string('item_name')->nullable();
            $table->string('gudang')->nullable();
            $table->string('relation_from')->nullable();
            $table->string('relation_name')->nullable();
            $table->integer('quantity')->nullable();
            $table->integer('qty_unit')->nullable();
            $table->integer('instock')->nullable();
            $table->integer('outstock')->nullable();
            $table->integer('qty_sistem')->nullable();
            $table->integer('qty_rusak')->nullable();
            $table->string('catatan')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamp('transaction_date')->nullable();
            $table->timestamps();

            $table->foreign('item_id')->references('id')->on('master_item_ict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_item_ict_stock');
    }
};