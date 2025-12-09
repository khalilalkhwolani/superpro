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
        // Composite indexes for better query performance
        if (!$this->indexExists('sales_invoice_items', 'idx_sales_invoice_items_invoice_product')) {
            Schema::table('sales_invoice_items', function (Blueprint $table) {
                $table->index(['sales_invoice_id', 'product_id'], 'idx_sales_invoice_items_invoice_product');
            });
        }

        if (!$this->indexExists('inventory_movements', 'idx_inventory_movements_product_warehouse_type')) {
            Schema::table('inventory_movements', function (Blueprint $table) {
                $table->index(['product_id', 'warehouse_id', 'movement_type'], 'idx_inventory_movements_product_warehouse_type');
            });
        }

        if (!$this->indexExists('journal_entry_lines', 'idx_journal_entry_lines_account_date')) {
            Schema::table('journal_entry_lines', function (Blueprint $table) {
                $table->index(['account_id', 'created_at'], 'idx_journal_entry_lines_account_date');
            });
        }

        if (!$this->indexExists('customer_payments', 'idx_customer_payments_customer_date')) {
            Schema::table('customer_payments', function (Blueprint $table) {
                $table->index(['customer_id', 'payment_date'], 'idx_customer_payments_customer_date');
            });
        }

        // Additional composite indexes for common query patterns
        if (!$this->indexExists('sales_invoices', 'idx_sales_invoices_paid_status')) {
            Schema::table('sales_invoices', function (Blueprint $table) {
                $table->index(['status', 'grand_total', 'paid_amount'], 'idx_sales_invoices_paid_status');
            });
        }

        if (!$this->indexExists('products', 'idx_products_active_category')) {
            Schema::table('products', function (Blueprint $table) {
                $table->index(['is_active', 'category_id', 'name'], 'idx_products_active_category');
            });
        }

        // Covering indexes for common query patterns
        if (!$this->indexExists('inventory', 'idx_inventory_warehouse_product_quantity')) {
            Schema::table('inventory', function (Blueprint $table) {
                $table->index(['warehouse_id', 'product_id', 'quantity'], 'idx_inventory_warehouse_product_quantity');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventory', function (Blueprint $table) {
            $table->dropIndex('idx_inventory_warehouse_product_quantity');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_active_category');
        });

        Schema::table('sales_invoices', function (Blueprint $table) {
            $table->dropIndex('idx_sales_invoices_paid_status');
        });

        Schema::table('customer_payments', function (Blueprint $table) {
            $table->dropIndex('idx_customer_payments_customer_date');
        });

        Schema::table('journal_entry_lines', function (Blueprint $table) {
            $table->dropIndex('idx_journal_entry_lines_account_date');
        });

        Schema::table('inventory_movements', function (Blueprint $table) {
            $table->dropIndex('idx_inventory_movements_product_warehouse_type');
        });

        Schema::table('sales_invoice_items', function (Blueprint $table) {
            $table->dropIndex('idx_sales_invoice_items_invoice_product');
        });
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
};