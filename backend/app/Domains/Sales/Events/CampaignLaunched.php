<?php

namespace App\Domains\Sales\Events;

use App\Shared\Contracts\IDomainEvent;
use App\Domains\Sales\Models\MarketingCampaign;
use DateTimeImmutable;

class CampaignLaunched implements IDomainEvent
{
    private DateTimeImmutable $occurredOn;
    public MarketingCampaign $campaign;

    public function __construct(MarketingCampaign $campaign)
    {
        $this->campaign = $campaign;
        $this->occurredOn = new DateTimeImmutable();
    }

    public function getAggregateId(): string
    {
        return (string) $this->campaign->id;
    }

    public function getOccurredOn(): DateTimeImmutable
    {
        return $this->occurredOn;
    }

    public function getEventName(): string
    {
        return 'CampaignLaunched';
    }

    public function toArray(): array
    {
        return [
            'campaign_id' => $this->campaign->id,
            'campaign_name' => $this->campaign->name,
            'budget' => $this->campaign->budget,
            'target_audience' => $this->campaign->target_audience,
            'launched_at' => $this->campaign->launched_at?->format('Y-m-d H:i:s'),
            'occurred_on' => $this->occurredOn->format('Y-m-d H:i:s'),
        ];
    }
}