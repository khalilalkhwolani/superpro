<?php

namespace App\Domains\Sales\Controllers;

use App\Domains\Sales\Models\MarketingCampaign;
use App\Domains\Sales\Resources\MarketingCampaignResource;
use App\Domains\Sales\Services\MarketingCampaignService;
use App\Domains\Sales\Requests\StoreMarketingCampaignRequest;
use App\Domains\Sales\Requests\UpdateMarketingCampaignRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class MarketingCampaignController extends Controller
{
    private MarketingCampaignService $marketingCampaignService;

    public function __construct(MarketingCampaignService $marketingCampaignService)
    {
        $this->marketingCampaignService = $marketingCampaignService;
    }

    /**
     * Display a listing of marketing campaigns.
     */
    public function index(Request $request): JsonResponse
    {
        $campaigns = $this->marketingCampaignService->getAllCampaigns($request->all());
        return response()->json(MarketingCampaignResource::collection($campaigns));
    }

    /**
     * Store a newly created marketing campaign.
     */
    public function store(StoreMarketingCampaignRequest $request): JsonResponse
    {
        $campaign = $this->marketingCampaignService->createCampaign($request->validated());
        return (new MarketingCampaignResource($campaign))
            ->response()
            ->setStatusCode(201);
    }

    /**
     * Display the specified marketing campaign.
     */
    public function show(MarketingCampaign $campaign): JsonResponse
    {
        return response()->json(new MarketingCampaignResource($campaign->load(['campaignAudiences', 'coupons'])));
    }

    /**
     * Update the specified marketing campaign.
     */
    public function update(UpdateMarketingCampaignRequest $request, MarketingCampaign $campaign): JsonResponse
    {
        $updatedCampaign = $this->marketingCampaignService->updateCampaign($campaign, $request->validated());
        return response()->json(new MarketingCampaignResource($updatedCampaign));
    }

    /**
     * Remove the specified marketing campaign.
     */
    public function destroy(MarketingCampaign $campaign): JsonResponse
    {
        $this->marketingCampaignService->deleteCampaign($campaign);
        return response()->json(['message' => 'Marketing campaign deleted successfully']);
    }

    /**
     * Launch the specified marketing campaign.
     */
    public function launch(MarketingCampaign $campaign): JsonResponse
    {
        $launchedCampaign = $this->marketingCampaignService->launchCampaign($campaign);
        return response()->json(new MarketingCampaignResource($launchedCampaign));
    }

    /**
     * Pause the specified marketing campaign.
     */
    public function pause(MarketingCampaign $campaign): JsonResponse
    {
        $pausedCampaign = $this->marketingCampaignService->pauseCampaign($campaign);
        return response()->json(new MarketingCampaignResource($pausedCampaign));
    }

    /**
     * Get campaign statistics.
     */
    public function statistics(MarketingCampaign $campaign): JsonResponse
    {
        $stats = $this->marketingCampaignService->getCampaignStatistics($campaign);
        return response()->json($stats);
    }
}