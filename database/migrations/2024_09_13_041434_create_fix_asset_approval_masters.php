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
        Schema::create('fix_asset_approval_masters', function (Blueprint $table) {
            $table->id();
            $table->string('type_approval')->nullable();
            $table->integer('approval_level')->nullable();
            $table->integer('approval_nik')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('fix_asset_approval_masters');
    }
};
