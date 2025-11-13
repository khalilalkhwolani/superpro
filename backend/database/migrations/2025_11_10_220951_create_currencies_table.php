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
        Schema::create('currencies', function (Blueprint $table) {
            $table->id();
            $table->string('code', 5)->unique();
            $table->string('name', 50);
            $table->string('symbol', 10);
            $table->boolean('is_default')->default(false);
            $table->decimal('exchange_rate', 18, 8)->default(1.00000000);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('code');
            $table->comment('العملات (SystemSettings.tsx)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('currencies');
    }
};
