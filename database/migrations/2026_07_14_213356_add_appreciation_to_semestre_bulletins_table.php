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
        Schema::table('semestre_bulletins', function (Blueprint $table) {
            $table->text('appreciation')->nullable()->after('note_examen_finale');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('semestre_bulletins', function (Blueprint $table) {
            $table->dropColumn('appreciation');
        });
    }
};
