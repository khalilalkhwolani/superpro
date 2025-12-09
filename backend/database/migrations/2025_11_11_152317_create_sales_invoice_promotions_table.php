<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('sales_invoice_promotions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('sales_invoice_id')->constrained('sales_invoices')->onDelete('cascade');
            $table->foreignId('promotion_id')->constrained('promotions')->onDelete('restrict');
            $table->decimal('discount_amount', 15, 2);
            $table->timestamps();

            $table->index(['sales_invoice_id', 'promotion_id']);
            $table->comment('العروض المطبقة على الفواتير (SalesLog.tsx)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_invoice_promotions');
    }
};
