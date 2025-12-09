<?php

namespace App\Shared\Services;

use App\Models\EventOutbox;
use App\Shared\Contracts\IDomainEvent;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class EventOutboxService
{
    /**
     * Store an event in the outbox within a database transaction
     */
    public function storeEvent(IDomainEvent $event, string $aggregateType, string $aggregateId): EventOutbox
    {
        return DB::transaction(function () use ($event, $aggregateType, $aggregateId) {
            $outboxEntry = EventOutbox::create([
                'event_type' => get_class($event),
                'aggregate_type' => $aggregateType,
                'aggregate_id' => $aggregateId,
                'payload' => $this->serializeEvent($event),
                'metadata' => $this->extractMetadata($event),
                'occurred_on' => $event->getOccurredOn(),
                'status' => 'pending',
            ]);

            Log::info('Event stored in outbox', [
                'event_type' => get_class($event),
                'aggregate_type' => $aggregateType,
                'aggregate_id' => $aggregateId,
                'outbox_id' => $outboxEntry->id,
            ]);

            return $outboxEntry;
        });
    }

    /**
     * Publish pending events from the outbox
     */
    public function publishPendingEvents(int $limit = 50): int
    {
        $pendingEvents = EventOutbox::pending()
            ->orderBy('occurred_on')
            ->limit($limit)
            ->get();

        $published = 0;

        foreach ($pendingEvents as $outboxEntry) {
            try {
                $this->publishEvent($outboxEntry);
                $published++;
            } catch (\Exception $e) {
                Log::error('Failed to publish event from outbox', [
                    'outbox_id' => $outboxEntry->id,
                    'event_type' => $outboxEntry->event_type,
                    'error' => $e->getMessage(),
                ]);

                $outboxEntry->markAsFailed($e->getMessage());
            }
        }

        return $published;
    }

    /**
     * Retry failed events that are ready for retry
     */
    public function retryFailedEvents(int $limit = 25): int
    {
        $failedEvents = EventOutbox::readyForRetry()
            ->orderBy('next_retry_at')
            ->limit($limit)
            ->get();

        $retried = 0;

        foreach ($failedEvents as $outboxEntry) {
            try {
                $this->publishEvent($outboxEntry);
                $retried++;
            } catch (\Exception $e) {
                Log::error('Failed to retry event from outbox', [
                    'outbox_id' => $outboxEntry->id,
                    'event_type' => $outboxEntry->event_type,
                    'retry_count' => $outboxEntry->retry_count,
                    'error' => $e->getMessage(),
                ]);

                $outboxEntry->markAsFailed($e->getMessage());
            }
        }

        return $retried;
    }

    /**
     * Get outbox statistics
     */
    public function getOutboxStats(): array
    {
        $stats = [
            'pending' => EventOutbox::where('status', 'pending')->count(),
            'processing' => EventOutbox::where('status', 'processing')->count(),
            'processed' => EventOutbox::where('status', 'processed')->count(),
            'failed' => EventOutbox::where('status', 'failed')->count(),
            'permanently_failed' => EventOutbox::where('status', 'permanently_failed')->count(),
            'total' => EventOutbox::count(),
        ];

        // Get oldest pending event
        $oldestPending = EventOutbox::pending()
            ->orderBy('occurred_on')
            ->first();

        $stats['oldest_pending_age'] = $oldestPending
            ? now()->diffInMinutes($oldestPending->occurred_on)
            : 0;

        return $stats;
    }

    /**
     * Clean up old processed events
     */
    public function cleanupProcessedEvents(int $daysOld = 7): int
    {
        try {
            $deleted = EventOutbox::where('status', 'processed')
                ->where('processed_at', '<', now()->subDays($daysOld))
                ->delete();

            Log::info("Cleaned up {$deleted} processed events older than {$daysOld} days");
            return $deleted;
        } catch (\Exception $e) {
            Log::error('Failed to cleanup processed events: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Publish a single event from the outbox
     */
    private function publishEvent(EventOutbox $outboxEntry): void
    {
        // Mark as processing
        $outboxEntry->update(['status' => 'processing']);

        try {
            $event = $this->deserializeEvent($outboxEntry);

            // Fire the event using Laravel's event system
            event($event);

            // Mark as processed
            $outboxEntry->markAsProcessed();

            Log::info('Event published from outbox', [
                'outbox_id' => $outboxEntry->id,
                'event_type' => $outboxEntry->event_type,
            ]);

        } catch (\Exception $e) {
            // Mark as failed
            $outboxEntry->markAsFailed($e->getMessage());
            throw $e;
        }
    }

    /**
     * Serialize an event for storage
     */
    private function serializeEvent(IDomainEvent $event): array
    {
        // Convert the event to an array, excluding some internal properties
        $data = [];

        // Get public properties
        $reflection = new \ReflectionClass($event);
        $properties = $reflection->getProperties(\ReflectionProperty::IS_PUBLIC);

        foreach ($properties as $property) {
            $name = $property->getName();
            if ($name !== 'occurredOn' && $name !== 'eventId') {
                $data[$name] = $event->$name;
            }
        }

        // Add methods that return data
        if (method_exists($event, 'getAggregateId')) {
            $data['aggregate_id'] = $event->getAggregateId();
        }

        if (method_exists($event, 'getEventName')) {
            $data['event_name'] = $event->getEventName();
        }

        return $data;
    }

    /**
     * Extract metadata from an event
     */
    private function extractMetadata(IDomainEvent $event): array
    {
        $metadata = [
            'event_id' => method_exists($event, 'getEventId') ? $event->getEventId() : null,
            'event_version' => method_exists($event, 'getEventVersion') ? $event->getEventVersion() : 1,
            'occurred_on' => $event->getOccurredOn()->toISOString(),
        ];

        return $metadata;
    }

    /**
     * Deserialize an event from the outbox entry
     */
    private function deserializeEvent(EventOutbox $outboxEntry): IDomainEvent
    {
        $eventClass = $outboxEntry->event_type;

        if (!class_exists($eventClass)) {
            throw new \Exception("Event class {$eventClass} does not exist");
        }

        // Create the event instance with the stored payload
        $payload = $outboxEntry->payload;

        // For domain events, we need to reconstruct them properly
        // This is a simplified version - in practice, you might need
        // more sophisticated deserialization based on the event type

        if (isset($payload['aggregate_id'])) {
            // Try to create the event with the aggregate ID
            $event = new $eventClass($payload['aggregate_id'], $payload);
        } else {
            // Fallback to creating with payload
            $event = new $eventClass($payload);
        }

        return $event;
    }
}