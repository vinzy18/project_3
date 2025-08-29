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
        Schema::create('application_employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('return_form_id');
            $table->string('app_name')->nullable();
            $table->string('username')->nullable();
            $table->string('password')->nullable();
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
        Schema::dropIfExists('application_employees');
    }
};
