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
        Schema::table('master_quality_specifics', function (Blueprint $table) {
            $table->unsignedBigInteger('quality_category_id')->nullable();

            $table->foreign('quality_category_id')->references('id')->on('master_quality_categories')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quality_specific', function (Blueprint $table) {
            //
        });
    }
};
