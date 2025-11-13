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
        Schema::create('stocktake_items', function (Blueprint $table) {
            $table->id();
            $table->foreignId('stocktake_id')->constrained('stocktakes')->onDelete('cascade');
            $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
            $table->foreignId('variant_id')->nullable()->constrained('product_variants')->onDelete('set null');
            $table->decimal('system_quantity', 15, 4);
            $table->decimal('counted_quantity', 15, 4)->default(0);
            $table->decimal('difference', 15, 4)->storedAs('counted_quantity - system_quantity');
            $table->enum('adjustment_status', ['pending', 'adjusted', 'skipped'])->default('pending');
            $table->text('adjustment_notes')->nullable();
            $table->foreignId('adjusted_by')->nullable()->constrained('users')->onDelete('set null');
            $table->timestamp('adjusted_at')->nullable();
            $table->timestamps();

            $table->index(['product_id', 'variant_id']);
            $table->comment('عناصر الجرد (StocktakeExecution.tsx)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stocktake_items');
    }
};
