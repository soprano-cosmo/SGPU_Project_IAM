<?php

namespace Database\Seeders;

use App\Models\Matiere;
use App\Models\Note;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TestNotesSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * @var array Map Niveau Licence -> Semestres disponibles
     */
    private array $niveauToSemestres = [
        'L1' => [1, 2],
        'L2' => [3, 4],
        'L3' => [5, 6],
    ];

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->command->info('=== Début de la génération des notes de test ===');

        // Get all students with their classe
        $etudiants = User::whereHas('role', function ($query) {
            $query->where('name', 'etudiant');
        })->with('classe')->get();

        $this->command->info('Trouvé ' . $etudiants->count() . ' étudiant(s)');

        foreach ($etudiants as $etudiant) {
            $niveau = $etudiant->niveau_licence;
            $classe = $etudiant->classe;
            
            if (!$classe) {
                $this->command->warn('Étudiant ' . $etudiant->name . ' n\'a pas de classe, ignoré');
                continue;
            }

            $filiereId = $classe->filiere_id;
            $semestres = $this->niveauToSemestres[$niveau] ?? [];

            if (empty($semestres)) {
                continue;
            }

            // Get all matieres for this niveau AND filiere
            $matieres = Matiere::where('niveau_licence', $niveau)
                ->where('filiere_id', $filiereId)
                ->get();

            $this->command->info('Étudiant: ' . $etudiant->name . ' (' . $niveau . '), ' . $matieres->count() . ' matière(s)');

            foreach ($semestres as $semestre) {
                foreach ($matieres as $matiere) {
                    $this->generateNotesForStudentMatiereSemestre($etudiant, $matiere, $semestre);
                }
            }
        }

        $this->command->info('=== Génération terminée avec succès ! ===');
    }

    /**
     * Génère les notes pour un étudiant, une matière et un semestre
     */
    private function generateNotesForStudentMatiereSemestre(
        User $etudiant,
        Matiere $matiere,
        int $semestre
    ): void {
        // Professeur associé à la matière (s'il existe)
        $professeurId = $matiere->professeur_id ?? null;

        // Génère 2 notes d'interrogation
        for ($i = 0; $i < 2; $i++) {
            Note::create([
                'etudiant_id' => $etudiant->id,
                'matiere_id' => $matiere->id,
                'professeur_id' => $professeurId,
                'niveau_licence' => $etudiant->niveau_licence,
                'semestre' => $semestre,
                'valeur' => $this->randomNote(),
                'type' => 'interrogation',
                'commentaire' => 'Note de test (interrogation)',
            ]);
        }

        // Génère 2 notes de devoir
        for ($i = 0; $i < 2; $i++) {
            Note::create([
                'etudiant_id' => $etudiant->id,
                'matiere_id' => $matiere->id,
                'professeur_id' => $professeurId,
                'niveau_licence' => $etudiant->niveau_licence,
                'semestre' => $semestre,
                'valeur' => $this->randomNote(),
                'type' => 'devoir',
                'commentaire' => 'Note de test (devoir)',
            ]);
        }

        // Génère 1 note d'examen (type 'semestre' dans la base)
        Note::create([
            'etudiant_id' => $etudiant->id,
            'matiere_id' => $matiere->id,
            'professeur_id' => $professeurId,
            'niveau_licence' => $etudiant->niveau_licence,
            'semestre' => $semestre,
            'valeur' => $this->randomNote(),
            'type' => 'semestre',
            'commentaire' => 'Note de test (examen final / semestre)',
        ]);
    }

    /**
     * Génère une note aléatoire réaliste (6.00 à 20.00)
     */
    private function randomNote(): float
    {
        // Génère un nombre entre 6.00 et 20.00, avec 2 décimales
        return mt_rand(600, 2000) / 100;
    }
}
