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
        Schema::create('history_ticket_disposal_assets', function (Blueprint $table) {
            $table->id();
            $table->integer('disposal_id')->nullable();
            $table->integer('disposal_detail_id')->nullable();
            $table->integer('approved_1')->nullable();
            $table->integer('approved_2')->nullable();
            $table->integer('approved_3')->nullable();
            $table->integer('last_state')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('history_ticket_disposal_assets');
    }
};
