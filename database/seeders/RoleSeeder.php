<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\PermissionRegistrar;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Clear any cached roles and permissions
        app()[PermissionRegistrar::class]->forgetCachedPermissions();

        // Create roles if they don't already exist
        Role::firstOrCreate(['name' => 'Super Admin']);   // developer
        Role::firstOrCreate(['name' => 'Admin']);         // director
        Role::firstOrCreate(['name' => 'vet_dispenser']); // drug shop staff
    }
}
