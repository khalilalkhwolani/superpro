<?php

namespace App\Jobs;

use App\Services\EventOutboxService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Log;

class ProcessEventOutboxJob implements ShouldQueue
{
    use Queueable;

    public $queue = 'high-priority'; // Run on high priority queue

    public $tries = 3;
    public $backoff = [60, 300, 900]; // 1min, 5min, 15min
    public $timeout = 300; // 5 minutes timeout
    public $memory = 256; // Higher memory limit for event processing

    protected $limit;

    /**
     * Create a new job instance.
     */
    public function __construct(int $limit = 50)
    {
        $this->limit = $limit;
    }

    /**
     * Execute the job.
     */
    public function handle(EventOutboxService $outboxService): void
    {
        Log::info('Starting ProcessEventOutboxJob', ['limit' => $this->limit]);

        try {
            // First, retry any failed events that are ready
            $retried = $outboxService->retryFailedEvents(min(10, $this->limit / 2));
            Log::info("Retried {$retried} failed events");

            // Then publish pending events
            $published = $outboxService->publishPendingEvents($this->limit - $retried);
            Log::info("Published {$published} pending events");

            // Handle dead letter queue - move permanently failed events
            $deadLettered = $this->moveToDeadLetterQueue();
            Log::info("Moved {$deadLettered} events to dead letter queue");

            // Clean up old processed events (run occasionally)
            if (rand(1, 10) === 1) { // 10% chance to run cleanup
                $cleaned = $outboxService->cleanupProcessedEvents(7);
                Log::info("Cleaned up {$cleaned} old processed events");
            }

            Log::info('Completed ProcessEventOutboxJob successfully', [
                'retried' => $retried,
                'published' => $published,
                'dead_lettered' => $deadLettered,
            ]);

        } catch (\Exception $e) {
            Log::error('ProcessEventOutboxJob failed', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
            ]);

            throw $e;
        }
    }

    /**
     * Move permanently failed events to dead letter queue
     */
    private function moveToDeadLetterQueue(): int
    {
        $permanentlyFailed = \App\Models\EventOutbox::where('status', 'permanently_failed')
            ->where('updated_at', '<', now()->subMinutes(5)) // Wait 5 minutes after last failure
            ->limit(10)
            ->get();

        $moved = 0;

        foreach ($permanentlyFailed as $event) {
            try {
                // Create a dead letter job for manual review
                \Illuminate\Support\Facades\Queue::pushOn('dead-letter', new \App\Jobs\DeadLetterEventJob($event));

                // Mark as moved to dead letter
                $event->update(['status' => 'dead_lettered']);

                $moved++;
                Log::warning('Event moved to dead letter queue', [
                    'outbox_id' => $event->id,
                    'event_type' => $event->event_type,
                    'aggregate_type' => $event->aggregate_type,
                    'aggregate_id' => $event->aggregate_id,
                ]);

            } catch (\Exception $e) {
                Log::error('Failed to move event to dead letter queue', [
                    'outbox_id' => $event->id,
                    'error' => $e->getMessage(),
                ]);
            }
        }

        return $moved;
    }

    /**
     * Handle a job failure.
     */
    public function failed(\Throwable $exception): void
    {
        Log::error('ProcessEventOutboxJob permanently failed', [
            'error' => $exception->getMessage(),
            'attempts' => $this->attempts(),
        ]);
    }
}
