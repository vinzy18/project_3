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
        Schema::create('sap_item_groups', function (Blueprint $table) {
            $table->id();
            $table->integer('ItmsGrpCod')->nullable();
            $table->string('ItmsGrpNam')->nullable();
            $table->string('U_SOL_PREFIX')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sap_item_groups');
    }
};