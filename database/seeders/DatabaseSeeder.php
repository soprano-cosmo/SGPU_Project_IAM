<?php

namespace Database\Seeders;

use App\Models\AnneeScolaire;
use App\Models\Role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    public function run(): void
    {
        // Create roles if they don't exist
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'professeur']);
        Role::firstOrCreate(['name' => 'etudiant']);

        // Create active academic year if doesn't exist
        AnneeScolaire::firstOrCreate(
            ['libelle' => '2024-2025'],
            [
                'date_debut' => '2024-09-01',
                'date_fin' => '2025-06-30',
                'actif' => true,
            ]
        );

        // Seed the super admin
        $this->call(SuperAdminSeeder::class);
        
        // Seed filieres and their classes
        $this->call(FiliereClasseSeeder::class);
        
        // Seed professors assigned to classes
        $this->call(ProfessorClasseSeeder::class);
        
        // Seed matieres with their filiere and professor
        $this->call(MatiereSeeder::class);
        
        // Seed students assigned to classes
        $this->call(StudentClasseSeeder::class);
    }
}
