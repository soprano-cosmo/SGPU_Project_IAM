<?php

namespace App\Console\Commands;

use App\Models\Classe;
use App\Models\Filiere;
use App\Models\Matiere;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

#[Signature('app:reset-university-data')]
#[Description('Réinitialise toutes les données de l\'université en préservant le compte super admin')]
class ResetUniversityData extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // Confirm the action with the user
        if (!$this->confirm('Êtes-vous sûr de vouloir réinitialiser toutes les données de l\'université ? Cela supprimera tous les utilisateurs, classes, filières, matières, etc., sauf le compte super admin.')) {
            $this->info('Opération annulée.');
            return;
        }

        // Disable foreign key constraints temporarily
        Schema::disableForeignKeyConstraints();

        $this->info('Début de la réinitialisation...');

        // 1. Delete all pivot tables first
        $this->info('Suppression des tables pivots...');
        DB::table('classe_matieres')->truncate();
        DB::table('notes')->truncate();
        DB::table('presences')->truncate();
        DB::table('course_materials')->truncate();
        DB::table('emplois_du_temps')->truncate();
        DB::table('annonces')->truncate();

        // 2. Delete all users except super admin
        $this->info('Suppression des utilisateurs (sauf super admin)...');
        User::where('email', '!=', \Database\Seeders\SuperAdminSeeder::SUPER_ADMIN_EMAIL)->delete();

        // 3. Delete other data
        $this->info('Suppression des classes...');
        Classe::truncate();
        $this->info('Suppression des matières...');
        Matiere::truncate();
        $this->info('Suppression des filières...');
        Filiere::truncate();

        // Re-enable foreign key constraints
        Schema::enableForeignKeyConstraints();

        $this->info('✅ Réinitialisation terminée avec succès !');
        $this->info('Le compte super admin a été préservé.');
    }
}
