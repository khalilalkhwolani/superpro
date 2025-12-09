<?php

namespace App\Shared\Domain;

use App\Shared\Contracts\IDomainEvent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

abstract class AggregateRoot extends Model
{
    /**
     * @var Collection<IDomainEvent>
     */
    private Collection $domainEvents;

    public function __construct()
    {
        $this->domainEvents = collect();
    }

    /**
     * Record a domain event
     */
    protected function recordEvent(IDomainEvent $event): void
    {
        $this->domainEvents->push($event);
    }

    /**
     * Get and clear recorded domain events
     *
     * @return Collection<IDomainEvent>
     */
    public function releaseEvents(): Collection
    {
        $events = $this->domainEvents;
        $this->domainEvents = collect();
        return $events;
    }

    /**
     * Get recorded domain events without clearing them
     *
     * @return Collection<IDomainEvent>
     */
    public function getRecordedEvents(): Collection
    {
        return $this->domainEvents;
    }

    /**
     * Clear all recorded domain events
     */
    public function clearEvents(): void
    {
        $this->domainEvents = collect();
    }
}