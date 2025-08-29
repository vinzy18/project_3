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
        Schema::create('inventory_transfer_header', function (Blueprint $table) {
            $table->id();
            $table->string('operation')->nullable();
            $table->string('no_transfer')->nullable();
            $table->date('tanggal')->nullable();
            $table->string('relation_from')->nullable();
            $table->string('relation_from_text')->nullable();
            $table->string('relation_to')->nullable();
            $table->string('relation_to_text')->nullable();
            $table->text('catatan')->nullable();
            $table->string('status')->nullable();
            $table->string('gudang')->nullable();
            $table->string('created_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('inventory_transfer_header');
    }
};