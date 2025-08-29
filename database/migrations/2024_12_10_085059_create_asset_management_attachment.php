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
        Schema::create('asset_management_attachment', function (Blueprint $table) {
            $table->id();
            $table->integer('fix_asset_id')->nullable();
            $table->text('attachment_img')->nullable();
            $table->string('attachment_ext')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_management_attachment');
    }
};
