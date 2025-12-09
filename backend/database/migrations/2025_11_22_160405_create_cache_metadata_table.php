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
        Schema::create('cache_metadata', function (Blueprint $table) {
            $table->id();
            $table->string('cache_key')->unique()->index();
            $table->json('tags')->nullable(); // Store cache tags as JSON
            $table->integer('ttl')->default(3600); // Time to live in seconds
            $table->string('cache_type')->default('query'); // query, report, static
            $table->timestamp('last_accessed_at')->nullable();
            $table->integer('access_count')->default(0);
            $table->timestamps();

            // Indexes for performance
            $table->index(['cache_type', 'last_accessed_at']);
            $table->index('ttl');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cache_metadata');
    }
};
