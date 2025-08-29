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
        Schema::create('backup_data_employees', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('return_form_id');
            $table->string('file_name')->nullable();
            $table->string('file_loc')->nullable();
            $table->date('start_period')->nullable();
            $table->date('end_period')->nullable();
            $table->integer('file_size')->nullable();
            $table->text('description')->nullable();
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
        Schema::dropIfExists('backup_data_employees');
    }
};
