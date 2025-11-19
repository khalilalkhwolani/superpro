<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Disable foreign key constraints during seeding
        \Schema::disableForeignKeyConstraints();

        // Seed in dependency order
        $this->call([
            CurrencySeeder::class,
            ChartOfAccountsSeeder::class,
            ExpenseCategorySeeder::class,
            BranchSeeder::class,
            WarehouseSeeder::class,
            RolesAndPermissionsSeeder::class,
            UserSeeder::class,
            UnitSeeder::class,
            CategorySeeder::class,
            ProductSeeder::class,
            InventorySeeder::class,
            CustomerSeeder::class,
            SupplierSeeder::class,
            TransactionsSeeder::class,
        ]);

        // Re-enable foreign key constraints
        \Schema::enableForeignKeyConstraints();
    }
}

