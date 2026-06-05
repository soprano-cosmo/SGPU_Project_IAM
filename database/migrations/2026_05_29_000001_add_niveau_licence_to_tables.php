<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add niveau_licence to filieres - first nullable, then backfill, then make not null
        Schema::table('filieres', function (Blueprint $table) {
            $table->enum('niveau_licence', ['L1', 'L2', 'L3'])->nullable()->after('description');
        });

        // Add niveau_licence to matieres - first nullable, then backfill, then make not null
        Schema::table('matieres', function (Blueprint $table) {
            $table->enum('niveau_licence', ['L1', 'L2', 'L3'])->nullable()->after('coefficient');
        });

        // Add niveau_licence to classes - first nullable, then backfill, then make not null
        Schema::table('classes', function (Blueprint $table) {
            $table->enum('niveau_licence', ['L1', 'L2', 'L3'])->nullable()->after('niveau');
        });

        // Add niveau_licence to users (for students and professors)
        Schema::table('users', function (Blueprint $table) {
            $table->enum('niveau_licence', ['L1', 'L2', 'L3'])->nullable()->after('classe_id');
        });
    }

    public function down(): void
    {
        Schema::table('filieres', function (Blueprint $table) {
            $table->dropColumn('niveau_licence');
        });

        Schema::table('matieres', function (Blueprint $table) {
            $table->dropColumn('niveau_licence');
        });

        Schema::table('classes', function (Blueprint $table) {
            $table->dropColumn('niveau_licence');
        });

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('niveau_licence');
        });
    }
};
