<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Drop the check constraint on the 'tipe_menu' column
        DB::statement('ALTER TABLE menu_managers DROP CONSTRAINT IF EXISTS menu_managers_tipe_menu_check');

        // Change the 'tipe_menu' column to varchar
        Schema::table('menu_managers', function (Blueprint $table) {
            $table->string('tipe_menu')->change();
        });

        // Drop the existing enum type if it exists
        DB::statement("DROP TYPE IF EXISTS tipe_menu_enum");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Reverting the 'tipe_menu' column back to enum type
        Schema::table('menu_managers', function (Blueprint $table) {
            $table->enum('tipe_menu', ['HEAD', 'SUBMENU'])->default('HEAD')->change();
        });

        // Optionally, you can recreate the enum type if needed
        // DB::statement("CREATE TYPE tipe_menu_enum AS ENUM ('HEAD', 'SUBMENU')");
    }
};