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
        Schema::create('stock_opname_activities', function (Blueprint $table) {
            $table->id();
            $table->string('stock_opname_number')->nullable();
            $table->string('gudang')->nullable();
            $table->date('tgl_stockopname')->nullable();
            $table->date('tgl_posting')->nullable();
            $table->string('status_so')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamp('transaction_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock_opname_activities');
    }
};