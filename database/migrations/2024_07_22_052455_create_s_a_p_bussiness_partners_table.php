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
        Schema::create('sap_bussiness_partners', function (Blueprint $table) {
            $table->id();
            $table->string('CardCode')->nullable();
            $table->string('CardName')->nullable();
            $table->string('CardType')->nullable();
            $table->text('Address')->nullable();
            $table->string('ZipCode')->nullable();
            $table->text('MailAddres')->nullable();
            $table->string('Phone1')->nullable();
            $table->string('City')->nullable();
            $table->string('Country')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sap_bussiness_partners');
    }
};