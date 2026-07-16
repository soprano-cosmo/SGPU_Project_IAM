<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasTable('inscriptions')) {
            Schema::create('inscriptions', function (Blueprint $table) {
                $table->id();
                $table->foreignId('etudiant_id')->constrained('users')->cascadeOnDelete();
                $table->foreignId('annee_scolaire_id')->constrained('annee_scolaires')->cascadeOnDelete();
                $table->foreignId('classe_id')->nullable()->constrained('classes')->nullOnDelete();
                $table->string('niveau_licence', 10);
                $table->string('filiere_code', 50)->nullable();
                $table->decimal('moyenne_semestre_1', 5, 2)->nullable();
                $table->decimal('moyenne_semestre_2', 5, 2)->nullable();
                $table->decimal('moyenne_annuelle', 5, 2)->nullable();
                $table->string('decision', 30)->nullable();
                $table->string('statut', 30)->default('inscrit');
                $table->boolean('est_active')->default(true);
                $table->timestamps();

                $table->unique(['etudiant_id', 'annee_scolaire_id'], 'inscription_etudiant_annee_unique');
                $table->index(['annee_scolaire_id', 'niveau_licence']);
            });
        }

        if (!Schema::hasColumn('users', 'statut_scolaire')) {
            Schema::table('users', function (Blueprint $table) {
                $table->string('statut_scolaire', 30)->default('actif')->after('is_active');
            });
        }

        if (!Schema::hasColumn('notes', 'annee_scolaire_id')) {
            Schema::table('notes', function (Blueprint $table) {
                $table->foreignId('annee_scolaire_id')->nullable()->after('id')
                    ->constrained('annee_scolaires')->nullOnDelete();
            });
        }

        $activeYearId = DB::table('annee_scolaires')->where('actif', 1)->value('id');
        if ($activeYearId) {
            DB::table('notes')->whereNull('annee_scolaire_id')->update([
                'annee_scolaire_id' => $activeYearId,
            ]);
        }

        // Unicité classes : code + année
        $classIndexes = collect(DB::select('SHOW INDEX FROM classes'));
        if ($classIndexes->contains(fn ($i) => $i->Key_name === 'classes_code_unique')) {
            Schema::table('classes', function (Blueprint $table) {
                $table->dropUnique(['code']);
            });
        }
        if (!$classIndexes->contains(fn ($i) => $i->Key_name === 'classes_code_annee_unique')) {
            Schema::table('classes', function (Blueprint $table) {
                $table->unique(['code', 'annee_scolaire_id'], 'classes_code_annee_unique');
            });
        }

        // Bulletins : index FK puis nouvelle unique avec année
        $bulletinIndexes = collect(DB::select('SHOW INDEX FROM bulletins'));
        if (!$bulletinIndexes->contains(fn ($i) => $i->Key_name === 'bulletins_etudiant_id_index')) {
            Schema::table('bulletins', function (Blueprint $table) {
                $table->index('etudiant_id', 'bulletins_etudiant_id_index');
            });
        }
        if ($bulletinIndexes->contains(fn ($i) => $i->Key_name === 'bulletins_etudiant_id_niveau_licence_semestre_unique')) {
            Schema::table('bulletins', function (Blueprint $table) {
                $table->dropUnique('bulletins_etudiant_id_niveau_licence_semestre_unique');
            });
        }
        $bulletinIndexes = collect(DB::select('SHOW INDEX FROM bulletins'));
        if (!$bulletinIndexes->contains(fn ($i) => $i->Key_name === 'bulletins_etudiant_annee_niveau_semestre_unique')) {
            Schema::table('bulletins', function (Blueprint $table) {
                $table->unique(
                    ['etudiant_id', 'annee_scolaire_id', 'niveau_licence', 'semestre'],
                    'bulletins_etudiant_annee_niveau_semestre_unique'
                );
            });
        }

        // Semestre bulletins
        $sbIndexes = collect(DB::select('SHOW INDEX FROM semestre_bulletins'));
        if (!$sbIndexes->contains(fn ($i) => $i->Key_name === 'semestre_bulletins_etudiant_id_index')) {
            Schema::table('semestre_bulletins', function (Blueprint $table) {
                $table->index('etudiant_id', 'semestre_bulletins_etudiant_id_index');
            });
        }
        if ($sbIndexes->contains(fn ($i) => $i->Key_name === 'bulletin_unique')) {
            Schema::table('semestre_bulletins', function (Blueprint $table) {
                $table->dropUnique('bulletin_unique');
            });
        }
        $sbIndexes = collect(DB::select('SHOW INDEX FROM semestre_bulletins'));
        if (!$sbIndexes->contains(fn ($i) => $i->Key_name === 'semestre_bulletins_unique_annee')) {
            Schema::table('semestre_bulletins', function (Blueprint $table) {
                $table->unique(
                    ['etudiant_id', 'matiere_id', 'annee_scolaire_id', 'niveau_licence', 'semestre'],
                    'semestre_bulletins_unique_annee'
                );
            });
        }

        // Backfill inscriptions
        if ($activeYearId && DB::table('inscriptions')->count() === 0) {
            $etudiants = DB::table('users')
                ->join('roles', 'users.role_id', '=', 'roles.id')
                ->join('classes', 'users.classe_id', '=', 'classes.id')
                ->where('roles.name', 'etudiant')
                ->where('classes.annee_scolaire_id', $activeYearId)
                ->select(
                    'users.id as etudiant_id',
                    'users.classe_id',
                    'users.niveau_licence',
                    'classes.filiere_id'
                )
                ->get();

            $filiereCodes = DB::table('filieres')->pluck('code', 'id');

            foreach ($etudiants as $e) {
                DB::table('inscriptions')->insertOrIgnore([
                    'etudiant_id' => $e->etudiant_id,
                    'annee_scolaire_id' => $activeYearId,
                    'classe_id' => $e->classe_id,
                    'niveau_licence' => $e->niveau_licence,
                    'filiere_code' => $filiereCodes[$e->filiere_id] ?? null,
                    'statut' => 'inscrit',
                    'est_active' => true,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        // Intentionally minimal — données critiques
    }
};
