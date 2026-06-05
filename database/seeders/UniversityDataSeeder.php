<?php

namespace Database\Seeders;

use App\Models\AnneeScolaire;
use App\Models\Classe;
use App\Models\Filiere;
use App\Models\Matiere;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UniversityDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // First, make sure we have an active school year
        $anneeScolaire = AnneeScolaire::firstOrCreate(
            ['libelle' => '2024-2025'],
            [
                'date_debut' => '2024-09-01',
                'date_fin' => '2025-06-30',
                'actif' => true,
            ]
        );

        // Get the professeur role
        $professeurRole = Role::where('name', 'professeur')->first();
        if (!$professeurRole) {
            $professeurRole = Role::create(['name' => 'professeur']);
        }

        // Define Malian first names and last names
        $malianFirstNames = [
            'Amadou', 'Fatoumata', 'Oumar', 'Oumou', 'Moussa', 'Mariam', 'Sekou', 'Aminata', 
            'Mamadou', 'Hawa', 'Boubacar', 'Aissata', 'Mahamadou', 'Fanta', 'Aly', 'Ramata'
        ];
        $malianLastNames = [
            'Traoré', 'Keïta', 'Coulibaly', 'Maïga', 'Diarra', 'Diallo', 'Sidibé', 'Cissé',
            'Touré', 'Koné', 'Bakayoko', 'Sangaré', 'Kouyaté', 'Camara', 'Sylla', 'Diawara'
        ];

        // Define filieres data (3 filieres, each with L1, L2, L3)
        $filieresData = [
            [
                'code' => 'GI',
                'libelle' => 'Génie Informatique',
                'description' => 'Filière de formation en informatique et technologies de l\'information',
                'matieres' => [
                    ['code' => 'ALGO', 'libelle' => 'Algorithmique', 'coefficient' => 4],
                    ['code' => 'BDD', 'libelle' => 'Bases de Données', 'coefficient' => 3],
                    ['code' => 'POO', 'libelle' => 'Programmation Orientée Objet', 'coefficient' => 4],
                ],
            ],
            [
                'code' => 'GE',
                'libelle' => 'Gestion des Entreprises',
                'description' => 'Filière de formation en gestion et administration des entreprises',
                'matieres' => [
                    ['code' => 'GEST', 'libelle' => 'Gestion Générale', 'coefficient' => 3],
                    ['code' => 'COMPTA', 'libelle' => 'Comptabilité', 'coefficient' => 4],
                    ['code' => 'MARK', 'libelle' => 'Marketing', 'coefficient' => 3],
                ],
            ],
            [
                'code' => 'DP',
                'libelle' => 'Droit Public',
                'description' => 'Filière de formation en droit public et administration publique',
                'matieres' => [
                    ['code' => 'DROIT-C', 'libelle' => 'Droit Constitutionnel', 'coefficient' => 4],
                    ['code' => 'DROIT-A', 'libelle' => 'Droit Administratif', 'coefficient' => 4],
                    ['code' => 'SCI-POL', 'libelle' => 'Science Politique', 'coefficient' => 3],
                ],
            ],
        ];

        // Loop through each filiere
        foreach ($filieresData as $filiereData) {
            // Create or get the filiere (we'll create one for each level? Wait no, let's create filiere per level? Wait, no, looking at existing model, Filiere has niveau_licence. Oh right!
            // Wait, let's create filiere for each level L1, L2, L3
            foreach (['L1', 'L2', 'L3'] as $niveauLicence) {
                $filiere = Filiere::updateOrCreate(
                    ['code' => $filiereData['code'] . '-' . $niveauLicence],
                    [
                        'libelle' => $filiereData['libelle'] . ' ' . $niveauLicence,
                        'description' => $filiereData['description'],
                        'niveau_licence' => $niveauLicence,
                    ]
                );

                // Create corresponding class
                $classe = Classe::updateOrCreate(
                    ['code' => $niveauLicence . '-' . $filiereData['code']],
                    [
                        'filiere_id' => $filiere->id,
                        'annee_scolaire_id' => $anneeScolaire->id,
                        'libelle' => 'Licence ' . substr($niveauLicence, 1) . ' ' . $filiereData['libelle'],
                        'niveau' => intval(substr($niveauLicence, 1)),
                        'niveau_licence' => $niveauLicence,
                    ]
                );
            }

            // Create 2 professors per filiere
            $professors = [];
            for ($i = 0; $i < 2; $i++) {
                $firstName = $malianFirstNames[array_rand($malianFirstNames)];
                $lastName = $malianLastNames[array_rand($malianLastNames)];
                $email = strtolower($firstName . '.' . $lastName . '@universite.ml');

                $professor = User::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => 'Prof. ' . $firstName . ' ' . $lastName,
                        'role_id' => $professeurRole->id,
                        'password' => Hash::make('password123'),
                        'first_login' => true,
                        'classe_id' => null,
                        'niveau_licence' => 'L1', // dummy for professor
                    ]
                );
                $professors[] = $professor;
            }

            // Create matieres for each niveau and link to professors
            foreach (['L1', 'L2', 'L3'] as $index => $niveauLicence) {
                foreach ($filiereData['matieres'] as $matiereIndex => $matiereData) {
                    $filiere = Filiere::where('code', $filiereData['code'] . '-' . $niveauLicence)->first();
                    $professor = $professors[$matiereIndex % count($professors)];
                    
                    $matiere = Matiere::updateOrCreate(
                        ['code' => $matiereData['code'] . '-' . $niveauLicence],
                        [
                            'filiere_id' => $filiere->id,
                            'libelle' => $matiereData['libelle'],
                            'coefficient' => $matiereData['coefficient'],
                            'niveau_licence' => $niveauLicence,
                            'professeur_id' => $professor->id,
                        ]
                    );

                    // Link matiere to classe in classe_matieres table
                    $classe = Classe::where('code', $niveauLicence . '-' . $filiereData['code'])->first();
                    DB::table('classe_matieres')->updateOrInsert(
                        ['classe_id' => $classe->id, 'matiere_id' => $matiere->id],
                        ['professeur_id' => $professor->id, 'created_at' => now(), 'updated_at' => now()]
                    );
                }
            }
        }

        $this->command->info('University test data seeded successfully!');
    }
}
