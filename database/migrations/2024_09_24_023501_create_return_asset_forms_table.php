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
        Schema::create('return_asset_form', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('asset_user_id');
            $table->integer('asset_id')->nullable();
            $table->boolean('isReturned')->nullable();
            $table->text('assetReceived')->nullable();
            $table->boolean('isFile')->nullable();
            $table->boolean('isConsequence')->nullable();
            $table->string('employee_nik')->nullable();
            $table->string('employee_name')->nullable();
            $table->integer('user_id')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('return_asset_forms');
    }
};
