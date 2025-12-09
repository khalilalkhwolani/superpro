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
        // Performance indexes for purchase_orders table
        if (!$this->indexExists('purchase_orders', 'idx_purchase_orders_supplier_status')) {
            Schema::table('purchase_orders', function (Blueprint $table) {
                $table->index(['supplier_id', 'status'], 'idx_purchase_orders_supplier_status');
            });
        }
        if (!$this->indexExists('purchase_orders', 'idx_purchase_orders_order_date')) {
            Schema::table('purchase_orders', function (Blueprint $table) {
                $table->index(['order_date'], 'idx_purchase_orders_order_date');
            });
        }
        if (!$this->indexExists('purchase_orders', 'idx_purchase_orders_created_status')) {
            Schema::table('purchase_orders', function (Blueprint $table) {
                $table->index(['created_at', 'status'], 'idx_purchase_orders_created_status');
            });
        }

        // Performance indexes for purchase_invoices table
        if (!$this->indexExists('purchase_invoices', 'idx_purchase_invoices_supplier_status')) {
            Schema::table('purchase_invoices', function (Blueprint $table) {
                $table->index(['supplier_id', 'status'], 'idx_purchase_invoices_supplier_status');
            });
        }
        if (!$this->indexExists('purchase_invoices', 'idx_purchase_invoices_invoice_date')) {
            Schema::table('purchase_invoices', function (Blueprint $table) {
                $table->index(['invoice_date'], 'idx_purchase_invoices_invoice_date');
            });
        }
        if (!$this->indexExists('purchase_invoices', 'idx_purchase_invoices_due_date')) {
            Schema::table('purchase_invoices', function (Blueprint $table) {
                $table->index(['due_date'], 'idx_purchase_invoices_due_date');
            });
        }

        // Performance indexes for goods_receipts table
        if (!$this->indexExists('goods_receipts', 'idx_goods_receipts_purchase_order')) {
            Schema::table('goods_receipts', function (Blueprint $table) {
                $table->index(['purchase_order_id'], 'idx_goods_receipts_purchase_order');
            });
        }
        if (!$this->indexExists('goods_receipts', 'idx_goods_receipts_supplier_date')) {
            Schema::table('goods_receipts', function (Blueprint $table) {
                $table->index(['supplier_id', 'receipt_date'], 'idx_goods_receipts_supplier_date');
            });
        }

        // Performance indexes for supplier_payments table
        if (!$this->indexExists('supplier_payments', 'idx_supplier_payments_supplier_date')) {
            Schema::table('supplier_payments', function (Blueprint $table) {
                $table->index(['supplier_id', 'payment_date'], 'idx_supplier_payments_supplier_date');
            });
        }

        // Performance indexes for cash_movements table
        if (!$this->indexExists('cash_movements', 'idx_cash_movements_movement_date_type')) {
            Schema::table('cash_movements', function (Blueprint $table) {
                $table->index(['movement_date', 'movement_type'], 'idx_cash_movements_movement_date_type');
            });
        }


        // Performance indexes for chart_of_accounts table (additional)
        if (!$this->indexExists('chart_of_accounts', 'idx_chart_of_accounts_parent')) {
            Schema::table('chart_of_accounts', function (Blueprint $table) {
                $table->index(['parent_id'], 'idx_chart_of_accounts_parent');
            });
        }
        if (!$this->indexExists('chart_of_accounts', 'idx_chart_of_accounts_account_type_active')) {
            Schema::table('chart_of_accounts', function (Blueprint $table) {
                $table->index(['account_type', 'is_active'], 'idx_chart_of_accounts_account_type_active');
            });
        }

        // Performance indexes for users table (for HR)
        if (!$this->indexExists('users', 'idx_users_active_created')) {
            Schema::table('users', function (Blueprint $table) {
                $table->index(['is_active', 'created_at'], 'idx_users_active_created');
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
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('idx_users_active_created');
        });

        Schema::table('chart_of_accounts', function (Blueprint $table) {
            $table->dropIndex('idx_chart_of_accounts_account_type_active');
            $table->dropIndex('idx_chart_of_accounts_parent');
        });


        Schema::table('cash_movements', function (Blueprint $table) {
            $table->dropIndex('idx_cash_movements_movement_date_type');
        });

        Schema::table('supplier_payments', function (Blueprint $table) {
            $table->dropIndex('idx_supplier_payments_supplier_date');
        });

        Schema::table('goods_receipts', function (Blueprint $table) {
            $table->dropIndex('idx_goods_receipts_supplier_date');
            $table->dropIndex('idx_goods_receipts_purchase_order');
        });

        Schema::table('purchase_invoices', function (Blueprint $table) {
            $table->dropIndex('idx_purchase_invoices_due_date');
            $table->dropIndex('idx_purchase_invoices_invoice_date');
            $table->dropIndex('idx_purchase_invoices_supplier_status');
        });

        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropIndex('idx_purchase_orders_created_status');
            $table->dropIndex('idx_purchase_orders_order_date');
            $table->dropIndex('idx_purchase_orders_supplier_status');
        });
    }
};
