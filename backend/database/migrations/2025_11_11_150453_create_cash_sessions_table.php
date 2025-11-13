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
        Schema::create('cash_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('cash_register_id')->constrained('cash_registers')->onDelete('restrict');
            $table->foreignId('user_id')->constrained('users')->onDelete('restrict');
            $table->decimal('opening_balance', 15, 2)->default(0);
            $table->decimal('closing_balance', 15, 2)->nullable();
            $table->decimal('system_calculated_cash', 15, 2)->nullable();
            $table->decimal('difference', 15, 2)->storedAs('IFNULL(closing_balance, 0) - IFNULL(system_calculated_cash, 0)');
            $table->enum('status', ['open', 'closed', 'pending_verification'])->default('open');
            $table->timestamp('session_start')->default(DB::raw('CURRENT_TIMESTAMP'));
            $table->timestamp('session_end')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->index('cash_register_id');
            $table->index('user_id');
            $table->comment('جلسات الصندوق النقدي (CashierPOS.tsx)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_sessions');
    }
};
