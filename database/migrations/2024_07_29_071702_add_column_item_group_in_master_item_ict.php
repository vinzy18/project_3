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
        Schema::table('master_item_ict', function (Blueprint $table) {
            $table->integer('item_group')->nullable();
            $table->string('purc_uom')->nullable();
            $table->string('sell_uom')->nullable();
            $table->string('item_type')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_item_ict', function (Blueprint $table) {
            //
        });
    }
};