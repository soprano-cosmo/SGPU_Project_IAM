<?php

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class StudentClasseSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer ou créer le rôle "étudiant"
        $etudiantRole = Role::firstOrCreate(['name' => 'etudiant']);

        // Listes de prénoms et noms malien typiques
        $malianFirstNames = [
            'Ousmane', 'Aminata', 'Fatoumata', 'Sekou', 'Mamadou', 
            'Kadidia', 'Salimata', 'Adama', 'Mariam', 'Ibrahim', 
            'Hawa', 'Boubacar', 'Aissata', 'Mahamadou', 'Bintou', 'Alassane'
        ];
        $malianLastNames = [
            'Touré', 'Diakité', 'Doumbia', 'Sangaré', 'Sanogo', 
            'Maïga', 'Diallo', 'Koné', 'Traoré', 'Keïta', 
            'Coulibaly', 'Diarra', 'Sidibé', 'Cissé', 'Sogoba', 'Camara'
        ];

        // Récupérer toutes les classes
        $classes = Classe::all();

        // Pour chaque classe, créer 3 étudiants
        foreach ($classes as $classe) {
            for ($i = 0; $i < 3; $i++) {
                // Générer un prénom et nom aléatoires
                $firstName = $malianFirstNames[array_rand($malianFirstNames)];
                $lastName = $malianLastNames[array_rand($malianLastNames)];

                // Générer un email unique
                $email = strtolower($firstName . '.' . $lastName . '@student.ml');

                // Vérifier si l'email existe déjà pour éviter les doublons
                $existingUser = User::where('email', $email)->first();
                if ($existingUser) {
                    continue;
                }

                // Créer l'étudiant
                User::create([
                    'role_id' => $etudiantRole->id,
                    'name' => "$firstName $lastName",
                    'email' => $email,
                    'password' => Hash::make('password123'),
                    'first_login' => true,
                    'classe_id' => $classe->id,
                    'niveau_licence' => $classe->niveau_licence,
                ]);
            }
        }

        $this->command->info('Étudiants créés et assignés aux classes avec succès !');
    }
}
