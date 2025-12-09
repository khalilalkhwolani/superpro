<?php

namespace App\Domains\Sales\Controllers;

use App\Domains\Sales\Models\Coupon;
use App\Domains\Sales\Services\CouponService;
use App\Domains\Sales\Resources\CouponResource;
use App\Domains\Sales\Requests\StoreCouponRequest;
use App\Domains\Sales\Requests\UpdateCouponRequest;
use App\Domains\Sales\Requests\RedeemCouponRequest;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class CouponController extends Controller
{
    protected $couponService;

    public function __construct(CouponService $couponService)
    {
        $this->couponService = $couponService;
    }

    /**
     * Display a listing of coupons.
     */
    public function index(Request $request): JsonResponse
    {
        $coupons = $this->couponService->getCoupons($request->all());

        return response()->json([
            'data' => CouponResource::collection($coupons),
            'meta' => [
                'total' => $coupons->total(),
                'per_page' => $coupons->perPage(),
                'current_page' => $coupons->currentPage(),
                'last_page' => $coupons->lastPage(),
            ]
        ]);
    }

    /**
     * Store a newly created coupon.
     */
    public function store(StoreCouponRequest $request): JsonResponse
    {
        $coupon = $this->couponService->createCoupon($request->validated());

        return response()->json([
            'message' => 'Coupon created successfully',
            'data' => new CouponResource($coupon)
        ], 201);
    }

    /**
     * Display the specified coupon.
     */
    public function show(Coupon $coupon): JsonResponse
    {
        return response()->json([
            'data' => new CouponResource($coupon->load(['couponUsages']))
        ]);
    }

    /**
     * Update the specified coupon.
     */
    public function update(UpdateCouponRequest $request, Coupon $coupon): JsonResponse
    {
        $coupon = $this->couponService->updateCoupon($coupon, $request->validated());

        return response()->json([
            'message' => 'Coupon updated successfully',
            'data' => new CouponResource($coupon)
        ]);
    }

    /**
     * Remove the specified coupon.
     */
    public function destroy(Coupon $coupon): JsonResponse
    {
        $this->couponService->deleteCoupon($coupon);

        return response()->json([
            'message' => 'Coupon deleted successfully'
        ]);
    }

    /**
     * Redeem a coupon.
     */
    public function redeem(RedeemCouponRequest $request): JsonResponse
    {
        $result = $this->couponService->redeemCoupon($request->validated());

        return response()->json([
            'message' => 'Coupon redeemed successfully',
            'data' => $result
        ]);
    }

    /**
     * Validate a coupon.
     */
    public function validateCoupon(Request $request): JsonResponse
    {
        $request->validate([
            'code' => 'required|string',
            'customer_id' => 'required|exists:customers,id',
            'order_amount' => 'required|numeric|min:0'
        ]);

        $result = $this->couponService->validateCoupon(
            $request->code,
            $request->customer_id,
            $request->order_amount
        );

        return response()->json([
            'valid' => $result['valid'],
            'message' => $result['message'],
            'discount' => $result['discount'] ?? 0
        ]);
    }

    /**
     * Get coupon usage statistics.
     */
    public function usage(Coupon $coupon): JsonResponse
    {
        $usage = $this->couponService->getCouponUsage($coupon);

        return response()->json([
            'data' => $usage
        ]);
    }
}