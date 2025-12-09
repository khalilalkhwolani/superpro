<?php

namespace App\Domains\Sales\Controllers;

use App\Domains\Sales\Models\Promotion;
use App\Domains\Sales\Services\PromotionService;
use App\Domains\Sales\Resources\PromotionResource;
use App\Domains\Sales\Requests\StorePromotionRequest;
use App\Domains\Sales\Requests\UpdatePromotionRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class PromotionController extends Controller
{
    protected $promotionService;

    public function __construct(PromotionService $promotionService)
    {
        $this->promotionService = $promotionService;
    }

    /**
     * Display a listing of promotions.
     */
    public function index(Request $request): JsonResponse
    {
        $promotions = $this->promotionService->getPromotions($request->all());

        return response()->json([
            'data' => PromotionResource::collection($promotions),
            'meta' => [
                'total' => $promotions->total(),
                'per_page' => $promotions->perPage(),
                'current_page' => $promotions->currentPage(),
                'last_page' => $promotions->lastPage(),
            ]
        ]);
    }

    /**
     * Store a newly created promotion.
     */
    public function store(StorePromotionRequest $request): JsonResponse
    {
        $promotion = $this->promotionService->createPromotion($request->validated());

        return response()->json([
            'message' => 'Promotion created successfully',
            'data' => new PromotionResource($promotion->load(['promotionProducts.product']))
        ], 201);
    }

    /**
     * Display the specified promotion.
     */
    public function show(Promotion $promotion): JsonResponse
    {
        return response()->json([
            'data' => new PromotionResource($promotion->load([
                'promotionProducts.product',
                'promotionCustomers.customer',
                'couponUsages'
            ]))
        ]);
    }

    /**
     * Update the specified promotion.
     */
    public function update(UpdatePromotionRequest $request, Promotion $promotion): JsonResponse
    {
        $promotion = $this->promotionService->updatePromotion($promotion, $request->validated());

        return response()->json([
            'message' => 'Promotion updated successfully',
            'data' => new PromotionResource($promotion->load(['promotionProducts.product']))
        ]);
    }

    /**
     * Remove the specified promotion.
     */
    public function destroy(Promotion $promotion): JsonResponse
    {
        $this->promotionService->deletePromotion($promotion);

        return response()->json([
            'message' => 'Promotion deleted successfully'
        ]);
    }

    /**
     * Deactivate the promotion.
     */
    public function deactivate(Promotion $promotion): JsonResponse
    {
        $promotion = $this->promotionService->deactivatePromotion($promotion);

        return response()->json([
            'message' => 'Promotion deactivated successfully',
            'data' => new PromotionResource($promotion)
        ]);
    }

    /**
     * Apply promotion to order.
     */
    public function applyToOrder(Request $request): JsonResponse
    {
        $request->validate([
            'promotion_id' => 'required|exists:promotions,id',
            'order_id' => 'required|exists:sales_orders,id'
        ]);

        $result = $this->promotionService->applyPromotionToOrder(
            $request->promotion_id,
            $request->order_id
        );

        return response()->json([
            'message' => 'Promotion applied to order successfully',
            'data' => $result
        ]);
    }

    /**
     * Get promotion usage statistics.
     */
    public function usage(Promotion $promotion): JsonResponse
    {
        $usage = $this->promotionService->getPromotionUsage($promotion);

        return response()->json([
            'data' => $usage
        ]);
    }
}