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
        Schema::create('master_employees', function (Blueprint $table) {
            $table->id();
            $table->integer('hris_id');
            $table->string('nik_karyawan')->nullable();
            $table->string('nama_karyawan')->nullable();
            $table->string('gender')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('personal_mail')->nullable();
            $table->string('corporate_mail')->nullable();
            $table->string('position')->nullable();
            $table->integer('work_location_id')->nullable();
            $table->string('lokasi_kerja')->nullable();
            $table->integer('division_hris_id')->nullable();
            $table->string('division_name')->nullable();
            $table->integer('department_hris_id')->nullable();
            $table->string('department_name')->nullable();
            $table->integer('superior_hris_id')->nullable();
            $table->string('superior_name')->nullable();
            $table->text('photo')->nullable();
            $table->text('e_sign')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('master_employees');
    }
};