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
        Schema::create('disposal_assets', function (Blueprint $table) {
            $table->id();
            $table->string('disposal_no')->nullable();
            $table->string('disposal_asset')->nullable();
            $table->integer('state')->nullable();
            $table->integer('approved_1')->nullable();
            $table->integer('approved_2')->nullable();
            $table->integer('approved_3')->nullable();
            $table->string('created_by')->nullable();
            $table->date('created_date')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('disposal_assets');
    }
};
