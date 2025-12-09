<?php

namespace App\Jobs;

use App\Models\EventOutbox;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class DeadLetterEventJob implements ShouldQueue
{
    use Queueable;

    public $queue = 'dead-letter';
    public $tries = 1; // Only try once for dead letters
    public $timeout = 300; // 5 minutes timeout
    public $memory = 128; // Standard memory limit

    protected $eventOutbox;

    /**
     * Create a new job instance.
     */
    public function __construct(EventOutbox $eventOutbox)
    {
        $this->eventOutbox = $eventOutbox;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        // Log the dead letter event for manual review
        Log::critical('Dead letter event received for manual review', [
            'outbox_id' => $this->eventOutbox->id,
            'event_type' => $this->eventOutbox->event_type,
            'aggregate_type' => $this->eventOutbox->aggregate_type,
            'aggregate_id' => $this->eventOutbox->aggregate_id,
            'payload' => $this->eventOutbox->payload,
            'metadata' => $this->eventOutbox->metadata,
            'occurred_on' => $this->eventOutbox->occurred_on,
            'retry_count' => $this->eventOutbox->retry_count,
            'error_message' => $this->eventOutbox->error_message,
            'processed_at' => $this->eventOutbox->processed_at,
        ]);

        // Here you could:
        // 1. Send notifications to administrators
        // 2. Store in a separate dead letter table
        // 3. Trigger alerts or monitoring systems
        // 4. Create incident tickets

        // For now, we'll just log it and mark the outbox entry as dead letter processed
        $this->eventOutbox->update([
            'status' => 'dead_letter_processed',
            'processed_at' => now(),
        ]);

        // TODO: Implement notification system for dead letter events
        // Notification::send(
        //     User::role('admin')->get(),
        //     new DeadLetterEventNotification($this->eventOutbox)
        // );
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::emergency('DeadLetterEventJob failed - manual intervention required', [
            'outbox_id' => $this->eventOutbox->id,
            'error' => $exception->getMessage(),
            'trace' => $exception->getTraceAsString(),
        ]);

        // Mark as critical dead letter failure
        $this->eventOutbox->update([
            'status' => 'dead_letter_failed',
            'error_message' => $exception->getMessage(),
        ]);
    }
}
