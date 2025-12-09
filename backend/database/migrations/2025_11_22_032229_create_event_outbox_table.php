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
        Schema::create('event_outbox', function (Blueprint $table) {
            $table->id();
            $table->string('event_type'); // The event class name
            $table->string('aggregate_type'); // The aggregate/entity type
            $table->string('aggregate_id'); // The aggregate/entity ID
            $table->json('payload'); // Event data
            $table->json('metadata')->nullable(); // Additional metadata
            $table->timestamp('occurred_on'); // When the event occurred
            $table->timestamp('processed_at')->nullable(); // When the event was processed
            $table->string('status')->default('pending'); // pending, processing, processed, failed
            $table->integer('retry_count')->default(0); // Number of retry attempts
            $table->text('error_message')->nullable(); // Last error message
            $table->timestamp('next_retry_at')->nullable(); // When to retry next
            $table->timestamps();

            // Indexes for performance
            $table->index(['status', 'occurred_on']);
            $table->index(['aggregate_type', 'aggregate_id']);
            $table->index('event_type');
            $table->index('next_retry_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('event_outbox');
    }
};
