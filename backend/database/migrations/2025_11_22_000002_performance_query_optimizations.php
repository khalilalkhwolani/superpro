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
        // Additional composite indexes for complex query patterns

        // Additional index for sales invoice items with date filtering
        if (!$this->indexExists('sales_invoice_items', 'idx_sales_invoice_items_product_date')) {
            Schema::table('sales_invoice_items', function (Blueprint $table) {
                $table->index(['product_id', 'created_at'], 'idx_sales_invoice_items_product_date');
            });
        }

        // Index for inventory movements date-based queries
        if (!$this->indexExists('inventory_movements', 'idx_inventory_movements_date_type_quantity')) {
            Schema::table('inventory_movements', function (Blueprint $table) {
                $table->index(['created_at', 'movement_type', 'quantity'], 'idx_inventory_movements_date_type_quantity');
            });
        }


        // Index for sales invoices with multiple filter combinations
        if (!$this->indexExists('sales_invoices', 'idx_sales_invoices_branch_status_date_paid')) {
            Schema::table('sales_invoices', function (Blueprint $table) {
                $table->index(['branch_id', 'status', 'invoice_date', 'paid_amount'], 'idx_sales_invoices_branch_status_date_paid');
            });
        }

        // Index for customer payments with date and amount
        if (!$this->indexExists('customer_payments', 'idx_customer_payments_date_amount')) {
            Schema::table('customer_payments', function (Blueprint $table) {
                $table->index(['payment_date', 'amount'], 'idx_customer_payments_date_amount');
            });
        }



        // Index for purchase orders with supplier and date
        if (!$this->indexExists('purchase_orders', 'idx_purchase_orders_supplier_date_status')) {
            Schema::table('purchase_orders', function (Blueprint $table) {
                $table->index(['supplier_id', 'order_date', 'status'], 'idx_purchase_orders_supplier_date_status');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('purchase_orders', function (Blueprint $table) {
            $table->dropIndex('idx_purchase_orders_supplier_date_status');
        });



        Schema::table('customer_payments', function (Blueprint $table) {
            $table->dropIndex('idx_customer_payments_date_amount');
        });

        Schema::table('sales_invoices', function (Blueprint $table) {
            $table->dropIndex('idx_sales_invoices_branch_status_date_paid');
        });


        Schema::table('inventory_movements', function (Blueprint $table) {
            $table->dropIndex('idx_inventory_movements_date_type_quantity');
        });

        Schema::table('sales_invoice_items', function (Blueprint $table) {
            $table->dropIndex('idx_sales_invoice_items_product_date');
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