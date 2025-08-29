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
        Schema::table('ict_request_form', function (Blueprint $table) {
            $table->string('requestform_number');
            $table->integer('status_id');
            $table->integer('ict_severity_id');
            $table->string('creator_id')->nullable();
            $table->string('creator_name')->nullable();
            $table->string('creator_dept')->nullable();
            $table->string('work_location')->nullable();
            $table->string('job_position')->nullable();
            $table->string('mobile_number')->nullable();
            $table->string('request_for')->nullable();
            $table->timestamp('require_date')->nullable();
            $table->text('hardware_request')->nullable();
            $table->string('hardware_request_detail')->nullable();
            $table->text('license_request')->nullable();
            $table->string('license_request_detail')->nullable();
            $table->text('access_request')->nullable();
            $table->string('access_request_detail')->nullable();
            $table->string('other_information')->nullable();
            $table->integer('status_approve_superior_1')->nullable();
            $table->string('approve_superior_1_by')->nullable();
            $table->string('approve_superior_1_name')->nullable();
            $table->string('approve_superior_1_date')->nullable();
            $table->integer('status_approve_superior_2')->nullable();
            $table->string('approve_superior_2_by')->nullable();
            $table->string('approve_superior_2_name')->nullable();
            $table->string('approve_superior_2_date')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ict_request_form', function (Blueprint $table) {
            //
        });
    }
};
