<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE notes MODIFY COLUMN type ENUM('interrogation', 'devoir', 'semestre') NOT NULL");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("ALTER TABLE notes MODIFY COLUMN type ENUM('interrogation', 'devoir', 'examen') NOT NULL");
    }
};
