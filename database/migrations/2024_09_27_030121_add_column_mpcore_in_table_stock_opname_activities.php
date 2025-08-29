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
        Schema::table('stock_opname_activities', function (Blueprint $table) {
            $table->string('so_type')->nullable();
            $table->string('nama_formulir')->nullable();
            $table->string('penanggung_jawab')->nullable();
            $table->text('remarks')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('stock_opname_activities', function (Blueprint $table) {
            //
        });
    }
};