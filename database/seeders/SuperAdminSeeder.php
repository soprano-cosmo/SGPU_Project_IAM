<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    // Define the super admin email as a constant for easy reference
    const SUPER_ADMIN_EMAIL = 'superadmin@universite.com';

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get the admin role
        $adminRole = Role::where('name', 'admin')->first();

        if (!$adminRole) {
            $this->command->error('Admin role not found!');
            return;
        }

        // Create or update the super admin user
        $superAdmin = User::updateOrCreate(
            ['email' => self::SUPER_ADMIN_EMAIL],
            [
                'name' => 'Super Administrateur',
                'role_id' => $adminRole->id,
                'password' => Hash::make('password123'), // You can change this later!
                'first_login' => true, // Force password change on first login
                'classe_id' => null,
                'niveau_licence' => null,
            ]
        );

        $this->command->info('Super admin created/updated successfully!');
        $this->command->info('Email: ' . self::SUPER_ADMIN_EMAIL);
        $this->command->info('Password: password123');
    }
}
