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
        Schema::table('suppliers', function (Blueprint $table) {
            $table->foreignId('chart_of_account_id')->nullable()->constrained('chart_of_accounts')->after('payment_terms');
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('restrict')->after('chart_of_account_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropForeign(['chart_of_account_id']);
            $table->dropForeign(['created_by']);
            $table->dropColumn(['chart_of_account_id', 'created_by']);
        });
    }
};
