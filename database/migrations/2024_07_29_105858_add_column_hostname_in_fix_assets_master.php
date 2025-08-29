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
        Schema::table('fix_assets_master', function (Blueprint $table) {
            $table->string('model')->nullable();
            $table->string('hostname')->nullable();
            $table->string('processor_name')->nullable();
            $table->string('ram')->nullable();
            $table->string('os_name')->nullable();
            $table->string('os_version')->nullable();
            $table->string('purchase_date')->nullable();
            $table->string('project_code')->nullable();
            $table->string('service_tag')->nullable();
            $table->string('sync_stock')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('fix_assets_master', function (Blueprint $table) {
            //
        });
    }
};