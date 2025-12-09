<?php

namespace App\Shared\Contracts;

interface IDomainEvent
{
    public function getAggregateId(): string;
    public function getOccurredOn(): \DateTimeImmutable;
    public function getEventName(): string;
}