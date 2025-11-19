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
        Schema::table('inventory_adjustment_items', function (Blueprint $table) {
            $table->renameColumn('new_quantity', 'adjusted_quantity');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('inventory_adjustment_items', function (Blueprint $table) {
            $table->renameColumn('adjusted_quantity', 'new_quantity');
        });
    }
};
