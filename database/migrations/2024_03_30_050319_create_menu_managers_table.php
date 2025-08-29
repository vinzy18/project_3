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
        Schema::create('menu_managers', function (Blueprint $table) {
            $table->id();
            $table->string('menu_id');
            $table->string('name');
            $table->enum('tipe_menu', ['HEAD', 'SUBMENU'])->default('HEAD');
            $table->string('link_menu')->nullable();
            $table->integer('parent_menu_id')->nullable();
            $table->string('icon_menu')->nullable();
            $table->string('urutan_menu')->nullable();
            $table->foreignId('permission_id')->nullable()->index();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('menu_managers');
    }
};