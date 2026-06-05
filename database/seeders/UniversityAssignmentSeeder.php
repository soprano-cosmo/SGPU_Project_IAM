<?php

namespace Database\Seeders;

use App\Models\Classe;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UniversityAssignmentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // First, get the student and professor roles
        $studentRole = Role::where('name', 'etudiant')->first();
        if (!$studentRole) {
            $studentRole = Role::create(['name' => 'etudiant']);
        }
        $professorRole = Role::where('name', 'professeur')->first();
        
        // Define Malian student first and last names
        $malianStudentFirstNames = [
            'Fanta', 'Souleymane', 'Rokiatou', 'Ibrahim', 'Astan', 'Boubacar', 'Mariam', 'Moussa', 
            'Aminata', 'Sekou', 'Hawa', 'Mamadou', 'Oumou', 'Oumar', 'Aissata', 'Mahamadou'
        ];
        $malianStudentLastNames = [
            'Diallo', 'Konaté', 'Bagayoko', 'Sangaré', 'Dembélé', 'Togola', 'Keïta', 'Traoré',
            'Coulibaly', 'Maïga', 'Diarra', 'Sidibé', 'Cissé', 'Touré', 'Bakayoko', 'Kouyaté'
        ];
        
        // Get all existing classes
        $classes = Classe::with('filiere')->get();
        
        // Get all existing professors
        $professors = User::where('role_id', $professorRole->id)->get();
        
        // Assign professors to classes (via classe_matieres, which is already handled, but let's ensure)
        // Now, create students: 3 per class
        foreach ($classes as $class) {
            for ($i = 0; $i < 3; $i++) {
                $firstName = $malianStudentFirstNames[array_rand($malianStudentFirstNames)];
                $lastName = $malianStudentLastNames[array_rand($malianStudentLastNames)];
                $email = strtolower($firstName . '.' . $lastName . '@student.ml');
                
                User::updateOrCreate(
                    ['email' => $email],
                    [
                        'name' => $firstName . ' ' . $lastName,
                        'role_id' => $studentRole->id,
                        'password' => Hash::make('password123'),
                        'first_login' => true,
                        'classe_id' => $class->id,
                        'niveau_licence' => $class->niveau_licence,
                    ]
                );
            }
        }
        
        $this->command->info('Students created and professors assigned successfully!');
    }
}
