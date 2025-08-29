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
        Schema::create('master_severities', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->integer('response_time')->nullable();
            $table->string('type_response')->nullable();
            $table->integer('resolving_time')->nullable();
            $table->string('type_resolving')->nullable();
            $table->string('created_by')->nullable();
            $table->string('modified_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_severities');
    }
};