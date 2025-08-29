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
        Schema::create('ict_severity', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('response_time');
            $table->string('response_type');
            $table->integer('resolve_time');
            $table->string('resolve_type');
            $table->string('created_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ict_severity');
    }
};
