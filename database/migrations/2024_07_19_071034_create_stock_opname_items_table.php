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
        Schema::create('stock_opname_items', function (Blueprint $table) {
            $table->id();
            $table->integer('stock_opname_id')->nullable();
            $table->integer('item_id')->nullable();
            $table->string('item_name')->nullable();
            $table->integer('qty_sistem')->nullable();
            $table->integer('qty_fisik')->nullable();
            $table->integer('qty_rusak')->nullable();
            $table->integer('qty_stock')->nullable();
            $table->integer('qty_selisih')->nullable();
            $table->text('catatan')->nullable();
            $table->date('expired_date')->nullable();
            $table->string('created_by')->nullable();
            $table->string('gudang')->nullable();
            $table->integer('department_id')->nullable();
            $table->timestamps();

            $table->foreign('stock_opname_id')->references('id')->on('stock_opname_activities')->onDelete('cascade');
            $table->foreign('item_id')->references('id')->on('master_item_ict')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_opname_items');
    }
};