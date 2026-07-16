<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('semestre_clotures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('annee_scolaire_id')->constrained('annee_scolaires')->cascadeOnDelete();
            $table->unsignedTinyInteger('semestre');
            $table->string('niveau_licence', 10);
            $table->foreignId('cloture_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cloture_le');
            $table->unsignedInteger('lignes_calculees')->default(0);
            $table->timestamps();

            $table->unique(['annee_scolaire_id', 'semestre'], 'semestre_cloture_unique');
        });

        Schema::table('semestre_bulletins', function (Blueprint $table) {
            $table->foreignId('annee_scolaire_id')->nullable()->after('id')->constrained('annee_scolaires')->nullOnDelete();
            $table->foreignId('classe_id')->nullable()->after('etudiant_id')->constrained('classes')->nullOnDelete();
            $table->renameColumn('note_generale', 'note_classe');
            $table->renameColumn('note_examen_brute', 'note_examen');
            $table->renameColumn('note_examen_finale', 'note_finale');
        });

        Schema::table('semestre_bulletins', function (Blueprint $table) {
            $table->dropForeign(['cloture_par']);
            $table->dropColumn(['est_cloture', 'cloture_par', 'cloture_le']);
        });

        Schema::table('bulletins', function (Blueprint $table) {
            $table->foreignId('annee_scolaire_id')->nullable()->after('etudiant_id')->constrained('annee_scolaires')->nullOnDelete();
            $table->foreignId('classe_id')->nullable()->after('annee_scolaire_id')->constrained('classes')->nullOnDelete();
            $table->boolean('est_publie')->default(false)->after('appreciation');
        });
    }

    public function down(): void
    {
        Schema::table('bulletins', function (Blueprint $table) {
            $table->dropForeign(['annee_scolaire_id']);
            $table->dropForeign(['classe_id']);
            $table->dropColumn(['annee_scolaire_id', 'classe_id', 'est_publie']);
        });

        Schema::table('semestre_bulletins', function (Blueprint $table) {
            $table->boolean('est_cloture')->default(false);
            $table->foreignId('cloture_par')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('cloture_le')->nullable();
        });

        Schema::table('semestre_bulletins', function (Blueprint $table) {
            $table->dropForeign(['annee_scolaire_id']);
            $table->dropForeign(['classe_id']);
            $table->dropColumn(['annee_scolaire_id', 'classe_id']);
            $table->renameColumn('note_classe', 'note_generale');
            $table->renameColumn('note_examen', 'note_examen_brute');
            $table->renameColumn('note_finale', 'note_examen_finale');
        });

        Schema::dropIfExists('semestre_clotures');
    }
};
