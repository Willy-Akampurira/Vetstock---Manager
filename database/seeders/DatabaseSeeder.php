<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run the RoleSeeder to create roles
        $this->call(RoleSeeder::class);

        // Create a default Super Admin user
        $superAdmin = User::firstOrCreate(
            ['email' => 'superadmin@example.com'],
            [
                'name' => 'Super Admin',
                'password' => 'password', // auto-hashed by User model cast
            ]
        );
        $superAdmin->assignRole('Super Admin');

        // Create an Admin (Director)
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => 'password', // auto-hashed
            ]
        );
        $admin->assignRole('Admin');

        // Create a vet_dispenser (Drug shop staff)
        $vetDispenser = User::firstOrCreate(
            ['email' => 'vetdispenser@example.com'],
            [
                'name' => 'Vet Dispenser',
                'password' => 'password', // auto-hashed
            ]
        );
        $vetDispenser->assignRole('vet_dispenser');
    }
}
