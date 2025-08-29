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
            $table->integer('department_id')->nullable();
        });

        Schema::table('master_item_ict_stock', function (Blueprint $table) {
            $table->integer('department_id')->nullable();
        });

        Schema::table('stock_opname_activities', function (Blueprint $table) {
            $table->integer('department_id')->nullable();
        });

        Schema::table('inventory_transfer_item_temp', function (Blueprint $table) {
            $table->integer('department_id')->nullable();
        });

        Schema::table('inventory_transfer_header', function (Blueprint $table) {
            $table->integer('department_id')->nullable();
        });

        Schema::table('inventory_transfer_details', function (Blueprint $table) {
            $table->integer('department_id')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('master_item_ict', function (Blueprint $table) {
            $table->dropColumn('department_id');
        });

        Schema::table('master_item_ict_stock', function (Blueprint $table) {
            $table->dropColumn('department_id');
        });

        Schema::table('stock_opname_activities', function (Blueprint $table) {
            $table->dropColumn('department_id');
        });

        Schema::table('inventory_transfer_item_temp', function (Blueprint $table) {
            $table->dropColumn('department_id');
        });

        Schema::table('inventory_transfer_header', function (Blueprint $table) {
            $table->dropColumn('department_id');
        });

        Schema::table('inventory_transfer_details', function (Blueprint $table) {
            $table->dropColumn('department_id');
        });
    }
};