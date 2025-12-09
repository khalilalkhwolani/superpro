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
        Schema::create('sales_invoices', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number', 50)->unique();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('restrict');
            $table->foreignId('warehouse_id')->nullable()->constrained('warehouses')->onDelete('set null');
            $table->foreignId('customer_id')->nullable()->constrained('customers')->onDelete('set null');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->foreignId('cash_register_id')->nullable()->constrained('cash_registers')->onDelete('set null');
            $table->foreignId('cash_register_session_id')->nullable()->constrained('cash_sessions')->onDelete('set null');
            $table->datetime('invoice_date')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->datetime('due_date')->nullable();
            $table->decimal('subtotal', 15, 2);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('discount_amount', 15, 2)->default(0);
            $table->decimal('shipping_amount', 15, 2)->default(0);
            $table->decimal('grand_total', 15, 2);
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->decimal('due_amount', 15, 2)->storedAs('grand_total - paid_amount');
            $table->enum('status', ['draft', 'confirmed', 'paid', 'partially_paid', 'overdue', 'cancelled', 'returned'])->default('draft');
            $table->enum('source', ['pos', 'online', 'mobile', 'api'])->default('pos');
            $table->text('notes')->nullable();
            $table->softDeletes();
            $table->timestamps();

            $table->index('invoice_number');
            $table->index('invoice_date');
            $table->index('status');
            $table->index('customer_id');
            $table->index('cash_register_session_id');
            $table->index('deleted_at');
            $table->comment('فواتير المبيعات (SalesLog.tsx, CashierPOS.tsx)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_invoices');
    }
};
