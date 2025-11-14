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
            'process-sales-return',
            'record-customer-payment',
            'open-cashier-session',
            'close-cashier-session',
            'create-coupon',
            'manage-promotions',
            'return-sales-item',
            'manage-inventory',
            'manage-users',
            'manage-roles',
            'view-reports',
            'manage-system-settings',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles
        $superAdmin = Role::firstOrCreate(['name' => 'Super-Admin']);
        $warehouseManager = Role::firstOrCreate(['name' => 'Warehouse-Manager']);
        $salesManager = Role::firstOrCreate(['name' => 'Sales-Manager']);
        $cashier = Role::firstOrCreate(['name' => 'Cashier']);

        // Assign permissions to roles
        $superAdmin->syncPermissions($permissions);

        $warehouseManager->syncPermissions([
            'create-purchase-order',
            'view-purchase-orders',
            'update-purchase-order',
            'receive-goods',
            'manage-inventory',
            'view-reports',
        ]);

        $salesManager->syncPermissions([
            'create-sales-invoice',
            'view-sales-invoices',
            'update-sales-invoice',
            'process-sales-return',
            'record-customer-payment',
            'create-coupon',
            'manage-promotions',
            'view-reports',
        ]);

        $cashier->syncPermissions([
            'create-sales-invoice',
            'view-sales-invoices',
            'update-sales-invoice',
            'process-sales-return',
            'record-customer-payment',
            'open-cashier-session',
            'close-cashier-session',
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
                'branch_id' => 1,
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
                'branch_id' => 1,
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
                'branch_id' => 1,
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