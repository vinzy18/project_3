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
        Schema::create('master_departments', function (Blueprint $table) {
            $table->id();
            $table->integer('hris_id');
            $table->string('nama_departemen')->nullable();
            $table->integer('division_hris_id')->nullable();
            $table->string('division_hris_name')->nullable();
            $table->text('description')->nullable();
            $table->integer('head_department_id')->nullable();
            $table->string('head_department_name')->nullable();
            $table->integer('senior_head_department_id')->nullable();
            $table->string('senior_head_department_name')->nullable();
            $table->text('e_sign_head')->nullable();
            $table->text('e_sign_senior_head')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_departments');
    }
};