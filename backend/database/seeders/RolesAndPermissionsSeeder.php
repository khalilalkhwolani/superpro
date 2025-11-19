<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;
use Illuminate\Support\Facades\Gate;

class RolesAndPermissionsSeeder extends Seeder
{
    public function run()
    {
        // Ensure prerequisite data exists
        $branch = \App\Models\Branch::firstOrCreate(
            ['id' => 1], // Find by ID
            [ // Or create with these details if not found
                'code' => 'BR-HQ',
                'name' => 'Headquarters',
                'address' => 'Main Street, 123',
                'phone' => '555-0100',
                'email' => 'hq@example.com',
                'is_active' => true,
            ]
        );

        // Create permissions
        $permissions = [
            'create-purchase-order',
            'view-purchase-orders',
            'update-purchase-order',
            'delete-purchase-order',
            'receive-goods',
            'create-sales-invoice',
            'view-sales-invoices',
            'update-sales-invoice',
            'delete-sales-invoice',
            'return-sales-item',
            'process-sales-return',
            'record-customer-payment',
            'process-customer-payment',
            'make-supplier-payment',
            'open-cashier-session',
            'close-cashier-session',
            'view-inventory',
            'manage-inventory-adjustments',
            'manage-stock-transfers',
            'manage-stocktake',
            'complete-stocktake',
            'manage-inventory',
            'manage-users',
            'manage-roles',
            'view-reports',
            'manage-system-settings',
            'manage-suppliers',
            'manage-chart-of-accounts',
            'manage-journal-entries',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $superAdmin = Role::firstOrCreate(['name' => 'Super-Admin']);
        $warehouseManager = Role::firstOrCreate(['name' => 'Warehouse-Manager']);
        $cashier = Role::firstOrCreate(['name' => 'Cashier']);

        // Assign permissions to roles
        $superAdmin->syncPermissions($permissions);

        $warehouseManager->syncPermissions([
            'create-purchase-order',
            'view-purchase-orders',
            'update-purchase-order',
            'receive-goods',
            'view-inventory',
            'manage-inventory-adjustments',
            'manage-stock-transfers',
            'manage-stocktake',
            'complete-stocktake',
            'manage-inventory',
            'manage-suppliers',
            'manage-journal-entries',
            'view-reports',
        ]);

        $cashier->syncPermissions([
            'create-sales-invoice',
            'view-sales-invoices',
            'update-sales-invoice',
            'return-sales-item',
            'view-reports',
        ]);

        // Create test users with roles
        $superAdminUser = \App\Models\User::firstOrCreate(
            ['username' => 'superadmin'],
            [
                'email' => 'superadmin@example.com',
                'password_hash' => \Illuminate\Support\Facades\Hash::make('password'),
                'full_name' => 'Super Administrator',
                'phone' => '+966501234567',
                'branch_id' => $branch->id,
                'is_active' => true,
            ]
        );
        $superAdminUser->assignRole('Super-Admin');

        $warehouseManagerUser = \App\Models\User::firstOrCreate(
            ['username' => 'warehousemanager'],
            [
                'email' => 'warehouse@example.com',
                'password_hash' => \Illuminate\Support\Facades\Hash::make('password'),
                'full_name' => 'Warehouse Manager',
                'phone' => '+966507654321',
                'branch_id' => $branch->id,
                'is_active' => true,
            ]
        );
        $warehouseManagerUser->assignRole('Warehouse-Manager');

        $cashierUser = \App\Models\User::firstOrCreate(
            ['username' => 'cashier'],
            [
                'email' => 'cashier@example.com',
                'password_hash' => \Illuminate\Support\Facades\Hash::make('password'),
                'full_name' => 'Cashier User',
                'phone' => '+966509876543',
                'branch_id' => $branch->id,
                'is_active' => true,
            ]
        );
        $cashierUser->assignRole('Cashier');

        // Super-Admin gets all permissions via Gate::before
        // Temporarily commented out cache clearing to avoid issues
        // Gate::before(function ($user, $ability) {
        //     return $user->hasRole('Super-Admin') ? true : null;
        // });
    }
}