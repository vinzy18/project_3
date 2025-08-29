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
        Schema::create('rrf_references', function (Blueprint $table) {
            $table->id();
            $table->string('reference_code');
            $table->string('requestor_nik')->nullable();
            $table->string('requestor_name')->nullable();
            $table->unsignedBigInteger('dept_id')->nullable();
            $table->unsignedBigInteger('loc_id')->nullable();
            $table->string('project')->nullable();
            $table->date('require_date')->nullable();
            $table->string('employement_status')->nullable();
            $table->string('position')->nullable();
            $table->unsignedBigInteger('status')->nullable();
            $table->string('deliver_type')->nullable();
            $table->unsignedBigInteger('asset_id')->nullable();
            $table->string('asset_number')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('r_r_f_references');
    }
};
