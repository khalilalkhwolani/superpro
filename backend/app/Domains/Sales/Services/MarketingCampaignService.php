<?php

namespace App\Domains\Sales\Services;

use App\Domains\Sales\Models\MarketingCampaign;
use App\Domains\Sales\Models\CampaignAudience;
use App\Domains\Sales\Models\Coupon;
use App\Domains\Sales\Events\CampaignLaunched;
use App\Domains\Sales\Repositories\MarketingCampaignRepositoryInterface;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class MarketingCampaignService
{
    private MarketingCampaignRepositoryInterface $campaignRepository;

    public function __construct(MarketingCampaignRepositoryInterface $campaignRepository)
    {
        $this->campaignRepository = $campaignRepository;
    }

    /**
     * Get all marketing campaigns with optional filters.
     */
    public function getAllCampaigns(array $filters = []): Collection
    {
        return $this->campaignRepository->getAllWithFilters($filters);
    }

    /**
     * Create a new marketing campaign.
     */
    public function createCampaign(array $data): MarketingCampaign
    {
        return DB::transaction(function () use ($data) {
            $campaign = $this->campaignRepository->create($data);

            // Create campaign audiences if provided
            if (isset($data['audiences'])) {
                $this->createCampaignAudiences($campaign, $data['audiences']);
            }

            // Create coupons if provided
            if (isset($data['coupons'])) {
                $this->createCampaignCoupons($campaign, $data['coupons']);
            }

            return $campaign->load(['campaignAudiences', 'coupons']);
        });
    }

    /**
     * Update an existing marketing campaign.
     */
    public function updateCampaign(MarketingCampaign $campaign, array $data): MarketingCampaign
    {
        return DB::transaction(function () use ($campaign, $data) {
            $updatedCampaign = $this->campaignRepository->update($campaign, $data);

            // Update audiences if provided
            if (isset($data['audiences'])) {
                $this->updateCampaignAudiences($campaign, $data['audiences']);
            }

            // Update coupons if provided
            if (isset($data['coupons'])) {
                $this->updateCampaignCoupons($campaign, $data['coupons']);
            }

            return $updatedCampaign->load(['campaignAudiences', 'coupons']);
        });
    }

    /**
     * Delete a marketing campaign.
     */
    public function deleteCampaign(MarketingCampaign $campaign): bool
    {
        return $this->campaignRepository->delete($campaign);
    }

    /**
     * Launch a marketing campaign.
     */
    public function launchCampaign(MarketingCampaign $campaign): MarketingCampaign
    {
        $campaign->update([
            'status' => 'active',
            'launched_at' => now(),
        ]);

        // Fire campaign launched event
        event(new CampaignLaunched($campaign));

        return $campaign->fresh();
    }

    /**
     * Pause a marketing campaign.
     */
    public function pauseCampaign(MarketingCampaign $campaign): MarketingCampaign
    {
        return $campaign->update(['status' => 'paused']);
    }

    /**
     * Get campaign statistics.
     */
    public function getCampaignStatistics(MarketingCampaign $campaign): array
    {
        $coupons = $campaign->coupons;
        $totalCoupons = $coupons->count();
        $usedCoupons = $coupons->whereNotNull('used_at')->count();
        $usageRate = $totalCoupons > 0 ? ($usedCoupons / $totalCoupons) * 100 : 0;

        $totalDiscount = $coupons->whereNotNull('used_at')->sum('discount_amount');

        return [
            'campaign_id' => $campaign->id,
            'campaign_name' => $campaign->name,
            'status' => $campaign->status,
            'total_coupons' => $totalCoupons,
            'used_coupons' => $usedCoupons,
            'usage_rate' => round($usageRate, 2),
            'total_discount_given' => $totalDiscount,
            'remaining_coupons' => $totalCoupons - $usedCoupons,
            'launched_at' => $campaign->launched_at,
            'ends_at' => $campaign->ends_at,
            'days_remaining' => $campaign->ends_at ? now()->diffInDays($campaign->ends_at, false) : null,
        ];
    }

    /**
     * Create campaign audiences.
     */
    private function createCampaignAudiences(MarketingCampaign $campaign, array $audiences): void
    {
        foreach ($audiences as $audience) {
            CampaignAudience::create([
                'campaign_id' => $campaign->id,
                'customer_segment_id' => $audience['customer_segment_id'] ?? null,
                'min_purchase_amount' => $audience['min_purchase_amount'] ?? null,
                'max_purchase_amount' => $audience['max_purchase_amount'] ?? null,
                'customer_tags' => $audience['customer_tags'] ?? null,
            ]);
        }
    }

    /**
     * Update campaign audiences.
     */
    private function updateCampaignAudiences(MarketingCampaign $campaign, array $audiences): void
    {
        $campaign->campaignAudiences()->delete(); // Remove existing
        $this->createCampaignAudiences($campaign, $audiences); // Create new
    }

    /**
     * Create campaign coupons.
     */
    private function createCampaignCoupons(MarketingCampaign $campaign, array $coupons): void
    {
        foreach ($coupons as $couponData) {
            Coupon::create([
                'campaign_id' => $campaign->id,
                'code' => $couponData['code'],
                'discount_type' => $couponData['discount_type'],
                'discount_value' => $couponData['discount_value'],
                'minimum_purchase' => $couponData['minimum_purchase'] ?? null,
                'usage_limit' => $couponData['usage_limit'] ?? null,
                'expires_at' => $couponData['expires_at'] ?? null,
            ]);
        }
    }

    /**
     * Update campaign coupons.
     */
    private function updateCampaignCoupons(MarketingCampaign $campaign, array $coupons): void
    {
        $campaign->coupons()->delete(); // Remove existing
        $this->createCampaignCoupons($campaign, $coupons); // Create new
    }
}