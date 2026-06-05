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
        Schema::table('notes', function (Blueprint $table) {
            $table->string('niveau_licence')->after('professeur_id');
            $table->dropColumn('type');
        });

        Schema::table('notes', function (Blueprint $table) {
            $table->enum('type', ['interrogation', 'devoir', 'semestre'])->after('valeur');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('notes', function (Blueprint $table) {
            $table->dropColumn('niveau_licence');
            $table->dropColumn('type');
        });

        Schema::table('notes', function (Blueprint $table) {
            $table->enum('type', ['interrogation', 'devoir', 'examen'])->after('valeur');
        });
    }
};
