<?php

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class ProfessorClasseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer le rôle "professeur" (ou le créer si nécessaire)
        $professeurRole = Role::firstOrCreate(['name' => 'professeur']);

        // Définir des listes de prénoms et noms malien typiques
        $malianFirstNames = [
            'Amadou', 'Fatoumata', 'Oumar', 'Oumou', 'Moussa', 'Mariam', 
            'Sekou', 'Harouna', 'Aminata', 'Ibrahim', 'Alassane', 'Bintou',
            'Mahamadou', 'Hawa', 'Boubacar', 'Aissata'
        ];
        $malianLastNames = [
            'Traoré', 'Keïta', 'Coulibaly', 'Maïga', 'Diarra', 'Diallo', 
            'Sidibé', 'Cissé', 'Touré', 'Konaté', 'Dembélé', 'Sogoba',
            'Sanogo', 'Sangaré', 'Kouyaté', 'Camara'
        ];

        // Récupérer toutes les classes existantes
        $classes = Classe::all();

        // Pour chaque classe, créer 2 professeurs dédiés
        foreach ($classes as $classe) {
            for ($i = 0; $i < 2; $i++) {
                // Générer un prénom et nom aléatoires
                $firstName = $malianFirstNames[array_rand($malianFirstNames)];
                $lastName = $malianLastNames[array_rand($malianLastNames)];

                // Générer un email unique
                $email = strtolower($firstName . '.' . $lastName . '@universite.ml');

                // Vérifier si l'email existe déjà (pour éviter les doublons si on relance le seeder)
                $existingUser = User::where('email', $email)->first();
                if ($existingUser) {
                    continue;
                }

                // Créer le professeur
                User::create([
                    'role_id' => $professeurRole->id,
                    'name' => "Prof. $firstName $lastName",
                    'email' => $email,
                    'password' => Hash::make('password123'),
                    'first_login' => true,
                    'classe_id' => $classe->id,
                    'niveau_licence' => $classe->niveau_licence,
                ]);
            }
        }

        $this->command->info('Professeurs créés et assignés avec succès !');
    }
}
