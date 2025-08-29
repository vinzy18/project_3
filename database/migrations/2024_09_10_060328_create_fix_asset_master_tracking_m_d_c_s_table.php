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
        Schema::create('fix_asset_master_tracking_mdc', function (Blueprint $table) {
            $table->id();
            $table->integer('doc_entry')->nullable();
            $table->integer('itr_number')->nullable();
            $table->date('doc_date')->nullable();
            $table->date('posting_date')->nullable();
            $table->string('bp_code')->nullable();
            $table->string('bp_name')->nullable();
            $table->string('site_code')->nullable();
            $table->string('site_name')->nullable();
            $table->string('item_code')->nullable();
            $table->string('item_name')->nullable();
            $table->string('from_whs')->nullable();
            $table->string('from_whsname')->nullable();
            $table->string('to_whs')->nullable();
            $table->string('to_whsname')->nullable();
            $table->text('remarks')->nullable();
            $table->string('type')->nullable();
            $table->integer('asset_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fix_asset_master_tracking_mdc');
    }
};