<?php

namespace Database\Seeders;

use App\Models\Filiere;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FiliereSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $filieres = [
            [
                'code' => 'GI',
                'libelle' => 'Génie Informatique',
                'description' => 'Formation en informatique et technologies de l\'information',
            ],
            [
                'code' => 'GE',
                'libelle' => 'Gestion des Entreprises',
                'description' => 'Formation en gestion et administration des entreprises',
            ],
            [
                'code' => 'DP',
                'libelle' => 'Droit Public',
                'description' => 'Formation en droit public et administration publique',
            ],
        ];

        foreach ($filieres as $filiere) {
            Filiere::firstOrCreate(
                ['code' => $filiere['code']],
                $filiere
            );
        }

        $this->command->info('Filières créées avec succès !');
    }
}
