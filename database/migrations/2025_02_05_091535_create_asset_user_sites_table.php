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
        Schema::create('asset_user_site', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('asset_handover_pic_id')->nullable();
            $table->unsignedBigInteger('form_id')->nullable();
            $table->unsignedBigInteger('asset_id')->nullable();
            $table->string('asset_number')->nullable();
            $table->string('asset_name')->nullable();
            $table->string('user_nik')->nullable();
            $table->string('user_name')->nullable();
            $table->unsignedBigInteger('user_department_id')->nullable();
            $table->string('user_department')->nullable();
            $table->string('user_position')->nullable();
            $table->string('user_contact')->nullable();
            $table->string('location')->nullable();
            $table->string('pic_nik')->nullable();
            $table->string('pic_name')->nullable();
            $table->string('status_asset')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('asset_user_sites');
    }
};
