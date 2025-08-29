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
        Schema::create('hocs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->unsignedBigInteger('status_id')->nullable();
            $table->integer('is_active')->nullable();
            $table->string('nik')->nullable();
            $table->string('created_by')->nullable();
            $table->string('assign_to')->nullable();
            $table->string('working_area')->nullable();
            $table->date('obs_date')->nullable();
            $table->string('obs_time')->nullable();
            $table->unsignedBigInteger('type')->nullable();
            $table->unsignedBigInteger('obs_action')->nullable();
            $table->string('tindakan_kondisi')->nullable();
            $table->unsignedBigInteger('tindakan_risk')->nullable();
            $table->unsignedBigInteger('kondisi_risk')->nullable();
            $table->string('unsafe_detail')->nullable();
            $table->string('unsafe_response')->nullable();
            $table->string('unsafe_evidence')->nullable();
            $table->unsignedBigInteger('probability')->nullable();
            $table->unsignedBigInteger('impact')->nullable();
            $table->unsignedBigInteger('risk_level')->nullable();
            $table->unsignedBigInteger('escalation')->nullable();
            $table->string('safe_detail')->nullable();
            $table->string('safe_evidence')->nullable();
            $table->string('nearmiss_detail')->nullable();
            $table->string('nearmiss_evidence')->nullable();
            $table->string('accident_report')->nullable();
            $table->string('nearmiss_response')->nullable();
            $table->string('quality_report_type')->nullable();
            $table->string('spesific_location')->nullable();
            $table->unsignedBigInteger('quality_category')->nullable();
            $table->unsignedBigInteger('quality_specific')->nullable();
            $table->string('quality_detail')->nullable();
            $table->string('quality_respond')->nullable();
            $table->string('pic_detail')->nullable();
            $table->string('employee_detail')->nullable();
            $table->date('end_date')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('hocs');
    }
};
