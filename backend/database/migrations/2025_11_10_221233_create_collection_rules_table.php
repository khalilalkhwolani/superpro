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
        Schema::create('collection_rules', function (Blueprint $table) {
            $table->id();
            $table->string('name', 100);
            $table->text('description')->nullable();
            $table->unsignedInteger('days_overdue');
            $table->enum('action_type', ['reminder', 'block_sales', 'write_off']);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('days_overdue');
            $table->comment('قواعد التحصيل (CollectionAutomation.tsx)');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('collection_rules');
    }
};
