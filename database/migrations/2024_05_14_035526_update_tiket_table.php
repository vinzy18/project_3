<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

#Migration buat ganti nama kolom di tabel tiket

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('ticket_mdc', function (Blueprint $table) {
            $table->renameColumn('department', 'department_id');
            $table->renameColumn('lokasi', 'lokasi_id');
            $table->renameColumn('status', 'status_id');
            $table->renameColumn('category', 'category_id');
            $table->renameColumn('case', 'case_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_mdc', function (Blueprint $table) {
            $table->string('department_id')->change();
            $table->string('lokasi_id')->change();
            $table->string('status_id')->change();
            $table->string('category_id')->change();
            $table->string('case_id')->change();
        });
    }
};
