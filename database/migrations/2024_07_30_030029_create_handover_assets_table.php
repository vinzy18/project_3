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
        Schema::create('handover_assets', function (Blueprint $table) {
            $table->id();
            $table->string('form_number');
            $table->string('nik')->nullable();
            $table->string('fullname')->nullable();
            $table->string('action_type')->nullable();
            $table->string('deliver_by')->nullable();
            $table->unsignedBigInteger('deliverer_id')->nullable();
            $table->text('deliverer_sign')->nullable();
            $table->string('receive_by')->nullable();
            $table->unsignedBigInteger('receiver_id')->nullable();
            $table->text('receiver_sign')->nullable();
            $table->string('acknowledge')->nullable();
            $table->unsignedBigInteger('acknowledge_id')->nullable();
            $table->text('acknowledge_sign')->nullable();
            $table->string('created_by')->nullable();
            $table->string('updated_by')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('handover_assets');
    }
};
