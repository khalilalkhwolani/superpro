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
        // Performance indexes for chart_of_accounts table
        if (!$this->indexExists('chart_of_accounts', 'idx_chart_of_accounts_account_code')) {
            Schema::table('chart_of_accounts', function (Blueprint $table) {
                $table->index(['account_code'], 'idx_chart_of_accounts_account_code');
            });
        }

        // Performance indexes for account_balances table
        if (!$this->indexExists('account_balances', 'idx_account_balances_last_updated')) {
            Schema::table('account_balances', function (Blueprint $table) {
                $table->index(['last_updated'], 'idx_account_balances_last_updated');
            });
        }
        if (!$this->indexExists('account_balances', 'idx_account_balances_account_updated')) {
            Schema::table('account_balances', function (Blueprint $table) {
                $table->index(['account_id', 'last_updated'], 'idx_account_balances_account_updated');
            });
        }

        // Performance indexes for journal_entry_lines table
        if (!$this->indexExists('journal_entry_lines', 'idx_journal_entry_lines_account_id')) {
            Schema::table('journal_entry_lines', function (Blueprint $table) {
                $table->index(['account_id'], 'idx_journal_entry_lines_account_id');
            });
        }
        if (!$this->indexExists('journal_entry_lines', 'idx_journal_entry_lines_entry_id')) {
            Schema::table('journal_entry_lines', function (Blueprint $table) {
                $table->index(['entry_id'], 'idx_journal_entry_lines_entry_id');
            });
        }

        // Performance indexes for sales_invoice_items table
        if (!$this->indexExists('sales_invoice_items', 'idx_sales_invoice_items_sales_invoice_id')) {
            Schema::table('sales_invoice_items', function (Blueprint $table) {
                $table->index(['sales_invoice_id'], 'idx_sales_invoice_items_sales_invoice_id');
            });
        }
        if (!$this->indexExists('sales_invoice_items', 'idx_sales_invoice_items_product_id')) {
            Schema::table('sales_invoice_items', function (Blueprint $table) {
                $table->index(['product_id'], 'idx_sales_invoice_items_product_id');
            });
        }

        // Performance indexes for inventory_movements table
        if (!$this->indexExists('inventory_movements', 'idx_inventory_movements_movement_type_date')) {
            Schema::table('inventory_movements', function (Blueprint $table) {
                $table->index(['movement_type', 'created_at'], 'idx_inventory_movements_movement_type_date');
            });
        }
        if (!$this->indexExists('inventory_movements', 'idx_inventory_movements_created_by')) {
            Schema::table('inventory_movements', function (Blueprint $table) {
                $table->index(['created_by'], 'idx_inventory_movements_created_by');
            });
        }

        // Performance indexes for inventory table
        if (!$this->indexExists('inventory', 'idx_inventory_product_id')) {
            Schema::table('inventory', function (Blueprint $table) {
                $table->index(['product_id'], 'idx_inventory_product_id');
            });
        }
        if (!$this->indexExists('inventory', 'idx_inventory_warehouse_id')) {
            Schema::table('inventory', function (Blueprint $table) {
                $table->index(['warehouse_id'], 'idx_inventory_warehouse_id');
            });
        }

        // Performance indexes for sales_invoices table (additional)
        if (!$this->indexExists('sales_invoices', 'idx_sales_invoices_user_date')) {
            Schema::table('sales_invoices', function (Blueprint $table) {
                $table->index(['user_id', 'invoice_date'], 'idx_sales_invoices_user_date');
            });
        }
        if (!$this->indexExists('sales_invoices', 'idx_sales_invoices_branch_date')) {
            Schema::table('sales_invoices', function (Blueprint $table) {
                $table->index(['branch_id', 'invoice_date'], 'idx_sales_invoices_branch_date');
            });
        }

        // Performance indexes for products table (additional)
        if (!$this->indexExists('products', 'idx_products_created_by')) {
            Schema::table('products', function (Blueprint $table) {
                $table->index(['created_by'], 'idx_products_created_by');
            });
        }

        // Performance indexes for journal_entries table (additional)
        if (!$this->indexExists('journal_entries', 'idx_journal_entries_currency')) {
            Schema::table('journal_entries', function (Blueprint $table) {
                $table->index(['currency_id'], 'idx_journal_entries_currency');
            });
        }
        if (!$this->indexExists('journal_entries', 'idx_journal_entries_created_by')) {
            Schema::table('journal_entries', function (Blueprint $table) {
                $table->index(['created_by'], 'idx_journal_entries_created_by');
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
        Schema::table('journal_entries', function (Blueprint $table) {
            $table->dropIndex('idx_journal_entries_created_by');
            $table->dropIndex('idx_journal_entries_currency');
        });

        Schema::table('products', function (Blueprint $table) {
            $table->dropIndex('idx_products_created_by');
        });

        Schema::table('sales_invoices', function (Blueprint $table) {
            $table->dropIndex('idx_sales_invoices_branch_date');
            $table->dropIndex('idx_sales_invoices_user_date');
        });

        Schema::table('inventory', function (Blueprint $table) {
            $table->dropIndex('idx_inventory_warehouse_id');
            $table->dropIndex('idx_inventory_product_id');
        });

        Schema::table('inventory_movements', function (Blueprint $table) {
            $table->dropIndex('idx_inventory_movements_created_by');
            $table->dropIndex('idx_inventory_movements_movement_type_date');
        });

        Schema::table('sales_invoice_items', function (Blueprint $table) {
            $table->dropIndex('idx_sales_invoice_items_product_id');
            $table->dropIndex('idx_sales_invoice_items_sales_invoice_id');
        });

        Schema::table('journal_entry_lines', function (Blueprint $table) {
            $table->dropIndex('idx_journal_entry_lines_entry_id');
            $table->dropIndex('idx_journal_entry_lines_account_id');
        });

        Schema::table('account_balances', function (Blueprint $table) {
            $table->dropIndex('idx_account_balances_account_updated');
            $table->dropIndex('idx_account_balances_last_updated');
        });

        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->dropIndex('idx_chart_of_accounts_account_code');
        });
    }
};