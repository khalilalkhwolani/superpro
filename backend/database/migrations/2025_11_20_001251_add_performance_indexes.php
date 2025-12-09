<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    
    public function up(): void
    {
        // Performance indexes for sales_invoices table
        if (!$this->indexExists('sales_invoices', 'idx_sales_invoices_customer_date')) {
            Schema::table('sales_invoices', function (Blueprint $table) {
                $table->index(['customer_id', 'invoice_date'], 'idx_sales_invoices_customer_date');
            });
        }
        if (!$this->indexExists('sales_invoices', 'idx_sales_invoices_branch_date')) {
            Schema::table('sales_invoices', function (Blueprint $table) {
                $table->index(['branch_id', 'invoice_date'], 'idx_sales_invoices_branch_date');
            });
        }
        if (!$this->indexExists('sales_invoices', 'idx_sales_invoices_status_date')) {
            Schema::table('sales_invoices', function (Blueprint $table) {
                $table->index(['status', 'invoice_date'], 'idx_sales_invoices_status_date');
            });
        }

        // Performance indexes for inventory table
        if (!$this->indexExists('inventory', 'idx_inventory_product_warehouse')) {
            Schema::table('inventory', function (Blueprint $table) {
                $table->index(['product_id', 'warehouse_id'], 'idx_inventory_product_warehouse');
            });
        }
        if (!$this->indexExists('inventory', 'idx_inventory_warehouse_quantity')) {
            Schema::table('inventory', function (Blueprint $table) {
                $table->index(['warehouse_id', 'quantity'], 'idx_inventory_warehouse_quantity');
            });
        }

        // Performance indexes for journal_entries table
        if (!$this->indexExists('journal_entries', 'idx_journal_entries_source')) {
            Schema::table('journal_entries', function (Blueprint $table) {
                $table->index(['source_type', 'source_id'], 'idx_journal_entries_source');
            });
        }
        if (!$this->indexExists('journal_entries', 'idx_journal_entries_date_status')) {
            Schema::table('journal_entries', function (Blueprint $table) {
                $table->index(['entry_date', 'status'], 'idx_journal_entries_date_status');
            });
        }

        // Performance indexes for products table
        if (!$this->indexExists('products', 'idx_products_category_active')) {
            Schema::table('products', function (Blueprint $table) {
                $table->index(['category_id', 'is_active'], 'idx_products_category_active');
            });
        }
        if (!$this->indexExists('products', 'idx_products_sku')) {
            Schema::table('products', function (Blueprint $table) {
                $table->index(['sku'], 'idx_products_sku');
            });
        }
        if (!$this->indexExists('products', 'idx_products_name')) {
            Schema::table('products', function (Blueprint $table) {
                $table->index(['name'], 'idx_products_name');
            });
        }

        // Performance indexes for customers table
        if (!$this->indexExists('customers', 'idx_customers_active_created')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->index(['is_active', 'created_at'], 'idx_customers_active_created');
            });
        }
        if (!$this->indexExists('customers', 'idx_customers_email')) {
            Schema::table('customers', function (Blueprint $table) {
                $table->index(['email'], 'idx_customers_email');
            });
        }

        // Performance indexes for inventory_movements table
        if (!$this->indexExists('inventory_movements', 'idx_inventory_movements_product_date')) {
            Schema::table('inventory_movements', function (Blueprint $table) {
                $table->index(['product_id', 'created_at'], 'idx_inventory_movements_product_date');
            });
        }
        if (!$this->indexExists('inventory_movements', 'idx_inventory_movements_warehouse_date')) {
            Schema::table('inventory_movements', function (Blueprint $table) {
                $table->index(['warehouse_id', 'created_at'], 'idx_inventory_movements_warehouse_date');
            });
        }
        if (!$this->indexExists('inventory_movements', 'idx_inventory_movements_reference')) {
            Schema::table('inventory_movements', function (Blueprint $table) {
                $table->index(['reference_type', 'reference_id'], 'idx_inventory_movements_reference');
            });
        }
    }

    /**
     * Check if an index exists on a table
     */
    private function indexExists(string $table, string $indexName): bool
    {
        $database = DB::getDatabaseName();
        $result = DB::select("
            SELECT COUNT(*) as count
            FROM information_schema.statistics
            WHERE table_schema = ? AND table_name = ? AND index_name = ?
        ", [$database, $table, $indexName]);

        return $result[0]->count > 0;
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop indexes in reverse order
        Schema::table('inventory_movements', function (Blueprint $table) {
            $table->dropIndex('idx_inventory_movements_reference');
            $table->dropIndex('idx_inventory_movements_warehouse_date');
            $table->dropIndex('idx_inventory_movements_product_date');
        });

        Schema::table('customers', function (Blueprint $table) {
            $table->dropIndex('idx_customers_email');
            $table->dropIndex('idx_customers_active_created');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_name');
            $table->dropIndex('idx_products_sku');
            $table->dropIndex('idx_products_category_active');
        });

        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropIndex('idx_journal_entries_date_status');
            $table->dropIndex('idx_journal_entries_source');
        });

        Schema::table('inventory', function (Blueprint $table) {
            $table->dropIndex('idx_inventory_warehouse_quantity');
            $table->dropIndex('idx_inventory_product_warehouse');
        });

        Schema::table('sales_invoices', function (Blueprint $table) {
            $table->dropIndex('idx_sales_invoices_status_date');
            $table->dropIndex('idx_sales_invoices_branch_date');
            $table->dropIndex('idx_sales_invoices_customer_date');
        });
    }
};
