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
        Schema::create('ict_request_form_items', function (Blueprint $table) {
            $table->id();
            $table->integer('request_form_id');
            $table->integer('item_id');
            $table->string('item_name');
            $table->integer('item_category_id')->nullable();
            $table->string('item_category_name')->nullable();
            $table->string('item_status')->nullable();
            $table->integer('ticket_ict_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ict_request_form_items');
    }
};
