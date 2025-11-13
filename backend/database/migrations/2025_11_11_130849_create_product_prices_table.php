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
        Schema::create('product_prices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
            $table->foreignId('unit_id')->constrained('units')->onDelete('restrict');
            $table->foreignId('branch_id')->constrained('branches')->onDelete('cascade');
            $table->decimal('cost_price', 15, 4);
            $table->decimal('selling_price', 15, 4);
            $table->decimal('min_price', 15, 4)->nullable();
            $table->decimal('max_price', 15, 4)->nullable();
            $table->date('effective_date');
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            // === بداية التعديل ===
            // قمنا بإضافة معامل ثاني وهو اسم مختصر ومخصص للقيد
            $table->unique(['product_id', 'branch_id', 'unit_id', 'effective_date'], 'prod_branch_unit_date_unique');
            // === نهاية التعديل ===

            $table->index(['product_id', 'branch_id']);
            $table->comment('أسعار المنتجات حسب الفرع والوحدة');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_prices');
    }
};
