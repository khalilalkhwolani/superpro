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
        Schema::create('end_of_day_reports', function (Blueprint $table) {
            $table->id();
            $table->foreignId('branch_id')->constrained('branches')->onDelete('restrict');
            $table->date('report_date');
            $table->unsignedInteger('sales_count')->default(0);
            $table->decimal('sales_amount', 15, 2)->default(0);
            $table->decimal('cash_sales', 15, 2)->default(0);
            $table->decimal('card_sales', 15, 2)->default(0);
            $table->decimal('credit_sales', 15, 2)->default(0);
            $table->unsignedInteger('returns_count')->default(0);
            $table->decimal('returns_amount', 15, 2)->default(0);
            $table->decimal('expenses_amount', 15, 2)->default(0);
            $table->decimal('cash_in_hand', 15, 2)->default(0);
            $table->decimal('system_calculated_cash', 15, 2)->default(0);
            $table->decimal('difference', 15, 2)->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('created_by')->constrained('users')->onDelete('restrict');
            $table->timestamps();

            $table->unique(['branch_id', 'report_date']);
            $table->index('report_date');
            $table->comment('تقارير نهاية اليوم (EndOfDayReport.tsx)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('end_of_day_reports');
    }
};
