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
        Schema::table('ticket_mdc', function (Blueprint $table) {
            DB::statement('ALTER TABLE ticket_mdc ALTER COLUMN department_id TYPE INTEGER USING department_id::integer');
            DB::statement('ALTER TABLE ticket_mdc ALTER COLUMN lokasi_id TYPE INTEGER USING lokasi_id::integer');
            DB::statement('ALTER TABLE ticket_mdc ALTER COLUMN status_id TYPE INTEGER USING status_id::integer');
            DB::statement('ALTER TABLE ticket_mdc ALTER COLUMN category_id TYPE INTEGER USING category_id::integer');
            DB::statement('ALTER TABLE ticket_mdc ALTER COLUMN case_id TYPE INTEGER USING case_id::integer');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('ticket_mdc', function (Blueprint $table) {
            DB::statement('ALTER TABLE ticket_mdc ALTER COLUMN department_id TYPE VARCHAR USING department_id::VARCHAR');
            DB::statement('ALTER TABLE ticket_mdc ALTER COLUMN lokasi_id TYPE VARCHAR USING lokasi_id::VARCHAR');
            DB::statement('ALTER TABLE ticket_mdc ALTER COLUMN status_id TYPE VARCHAR USING status_id::VARCHAR');
            DB::statement('ALTER TABLE ticket_mdc ALTER COLUMN category_id TYPE VARCHAR USING category_id::VARCHAR');
            DB::statement('ALTER TABLE ticket_mdc ALTER COLUMN case_id TYPE VARCHAR USING case_id::VARCHAR');
        });
    }
};
