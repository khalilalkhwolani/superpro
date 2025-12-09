<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use \App\Domains\HumanResources\Models\User;
use \Spatie\Permission\Models\Role;
use \App\Models\Branch;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        // Create a default branch
        $branch = Branch::firstOrCreate(
            ['id' => 1],
            [
                'name' => 'Main Branch',
                'code' => 'MAIN',
                'address' => 'Default Address',
                'phone' => '123456789',
                'email' => 'branch@example.com',
                'is_active' => true,
            ]
        );

        // Create roles using guard
        $adminRole = Role::firstOrCreate(['name' => 'Admin'], ['guard_name' => 'web']);
        $managerRole = Role::firstOrCreate(['name' => 'Manager'], ['guard_name' => 'web']);
        $cashierRole = Role::firstOrCreate(['name' => 'Cashier'], ['guard_name' => 'web']);

        // Create default admin user
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'username' => 'admin',
                'full_name' => 'System Administrator',
                'password_hash' => bcrypt('password'),
                'phone' => null,
                'branch_id' => $branch->id,
                'is_active' => true,
            ]
        );

        // Assign admin role
        $admin->assignRole($adminRole);
    }
}