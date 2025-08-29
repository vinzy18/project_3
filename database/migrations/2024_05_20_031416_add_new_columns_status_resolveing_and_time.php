<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
   public function up(): void
    {
        Schema::table('ticket_mdc', function (Blueprint $table) {
            $table->timestamp('assign_time')->nullable();
            $table->string('status_response')->nullable();
            $table->string('status_resolving')->nullable();
        });
    }

};
