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

        Schema::table('detail_kalibrasi_request', function (Blueprint $table) {
            $table->string('hasil_kalibrasi')->nullable();
        });

        Schema::table('ticket_mdc', function (Blueprint $table) {
                $table->longText('attecment_bap')->nullable();
        });

    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        //
    }
};
