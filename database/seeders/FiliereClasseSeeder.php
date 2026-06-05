<?php

namespace Database\Seeders;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Filiere;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FiliereClasseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // D'abord, récupérer l'année scolaire active (ou en créer une)
        $anneeScolaire = AnneeScolaire::firstOrCreate(
            ['libelle' => '2024-2025'],
            [
                'date_debut' => '2024-09-01',
                'date_fin' => '2025-06-30',
                'actif' => true,
            ]
        );

        // Définir les filières exemples
        $filieresData = [
            [
                'code' => 'GI',
                'libelle' => 'Génie Informatique',
                'description' => 'Formation en informatique et technologies de l\'information',
            ],
            [
                'code' => 'AA',
                'libelle' => 'Administration des Affaires',
                'description' => 'Formation en gestion et administration des entreprises',
            ],
        ];

        // Pour chaque filière, la créer et créer ses 3 classes
        foreach ($filieresData as $filiereData) {
            $filiere = Filiere::firstOrCreate(
                ['code' => $filiereData['code']],
                $filiereData
            );

            // Créer les 3 classes pour cette filière (L1, L2, L3)
            foreach (['L1', 'L2', 'L3'] as $index => $niveau) {
                Classe::firstOrCreate(
                    ['code' => "$niveau-{$filiere->code}"],
                    [
                        'filiere_id' => $filiere->id,
                        'annee_scolaire_id' => $anneeScolaire->id,
                        'libelle' => "Licence " . ($index + 1) . " {$filiere->libelle}",
                        'niveau' => $index + 1, // 1, 2 ou 3
                        'niveau_licence' => $niveau, // Pour compatibilité avec votre setup existant
                    ]
                );
            }
        }

        $this->command->info('Filières et classes créées avec succès !');
    }
}
