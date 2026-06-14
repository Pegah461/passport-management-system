<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permission
        $manageApp = Permission::create(['name' => 'manage app']);

        // Admin role — full access
        $adminRole = Role::create(['name' => 'admin']);
        $adminRole->givePermissionTo($manageApp);

        // Officer role — reviews applications
        $officerRole = Role::create(['name' => 'officer']);
        $officerRole->givePermissionTo($manageApp);

        // Citizen role — submits applications
        Role::create(['name' => 'citizen']);

        // Assign admin role to the first user (inserted in DatabaseSeeder)
        $admin = User::find(1);
        $admin->assignRole($adminRole);
    }
}