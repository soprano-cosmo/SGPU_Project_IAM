<?php

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\Filiere;
use App\Models\Matiere;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MatiereSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Définir les matières par filière avec cohérence
        $filieresMatieres = [
            'GI' => [ // Génie Informatique
                ['code' => 'INF-101', 'libelle' => 'Algorithmique et Programmation', 'coefficient' => 4],
                ['code' => 'INF-102', 'libelle' => 'Bases de Données', 'coefficient' => 3],
                ['code' => 'INF-103', 'libelle' => 'Réseaux Informatiques', 'coefficient' => 3],
                ['code' => 'INF-201', 'libelle' => 'Programmation Orientée Objet', 'coefficient' => 4],
                ['code' => 'INF-202', 'libelle' => 'Systèmes d\'Exploitation', 'coefficient' => 3],
                ['code' => 'INF-301', 'libelle' => 'Développement Web', 'coefficient' => 4],
            ],
            'AA' => [ // Administration des Affaires
                ['code' => 'GEST-101', 'libelle' => 'Comptabilité Générale', 'coefficient' => 4],
                ['code' => 'GEST-102', 'libelle' => 'Marketing Management', 'coefficient' => 3],
                ['code' => 'GEST-103', 'libelle' => 'Gestion de Projet', 'coefficient' => 3],
                ['code' => 'GEST-201', 'libelle' => 'Gestion Financière', 'coefficient' => 4],
                ['code' => 'GEST-202', 'libelle' => 'Droit des Affaires', 'coefficient' => 3],
                ['code' => 'GEST-301', 'libelle' => 'Stratégie d\'Entreprise', 'coefficient' => 4],
            ],
        ];

        // Récupérer toutes les filières
        $filieres = Filiere::all();

        foreach ($filieres as $filiere) {
            // Vérifier si on a des matières définies pour cette filière
            if (!isset($filieresMatieres[$filiere->code])) {
                continue;
            }

            // Récupérer tous les professeurs de cette filière (tous les profs des classes de la filière)
            $professeursFiliere = User::whereHas('role', function ($q) {
                $q->where('name', 'professeur');
            })->whereHas('classe', function ($q) use ($filiere) {
                $q->where('filiere_id', $filiere->id);
            })->get();

            $professeurIndex = 0;

            // Pour chaque matière définie pour cette filière
            foreach ($filieresMatieres[$filiere->code] as $index => $matiereData) {
                // Déterminer le niveau de licence (L1 pour les 2 premières, L2 pour les 2 suivantes, L3 pour les 2 dernières)
                $niveauLicence = match (true) {
                    $index < 2 => 'L1',
                    $index < 4 => 'L2',
                    default => 'L3',
                };

                // Récupérer le professeur suivant (pour rotation)
                $professeur = $professeursFiliere[$professeurIndex % count($professeursFiliere)];
                $professeurIndex++;

                // Créer la matière
                $matiere = Matiere::firstOrCreate(
                    ['code' => $matiereData['code']],
                    [
                        'filiere_id' => $filiere->id,
                        'libelle' => $matiereData['libelle'],
                        'coefficient' => $matiereData['coefficient'],
                        'niveau_licence' => $niveauLicence,
                        'professeur_id' => $professeur->id,
                    ]
                );

                // Lier cette matière à toutes les classes de la filière correspondant au niveau licence
                $classesNiveau = Classe::where('filiere_id', $filiere->id)
                    ->where('niveau_licence', $niveauLicence)
                    ->get();

                foreach ($classesNiveau as $classe) {
                    DB::table('classe_matieres')->updateOrInsert(
                        [
                            'classe_id' => $classe->id,
                            'matiere_id' => $matiere->id,
                        ],
                        [
                            'professeur_id' => $professeur->id,
                            'created_at' => now(),
                            'updated_at' => now(),
                        ]
                    );
                }
            }
        }

        $this->command->info('Matières créées et liées aux professeurs et classes avec succès !');
    }
}
