<?php

namespace App\Domains\Accounting\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreChartOfAccountRequest;
use App\Http\Requests\UpdateChartOfAccountRequest;
use App\Domains\Accounting\Models\ChartOfAccount;
use App\Domains\Accounting\Services\ChartOfAccountService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class ChartOfAccountController extends Controller
{
    protected $chartOfAccountService;

    public function __construct(ChartOfAccountService $chartOfAccountService)
    {
        $this->chartOfAccountService = $chartOfAccountService;
    }

    /**
     * Display the chart of accounts tree.
     */
    public function index(): JsonResponse
    {
        $tree = $this->chartOfAccountService->getTree();

        return response()->json([
            'data' => $tree,
            'message' => 'Chart of accounts retrieved successfully'
        ]);
    }

    /**
     * Get active accounts for dropdowns.
     */
    public function active(Request $request): JsonResponse
    {
        $type = $request->query('type');

        if ($type) {
            $accounts = $this->chartOfAccountService->getAccountsByType($type);
        } else {
            $accounts = $this->chartOfAccountService->getActiveAccounts();
        }

        return response()->json([
            'data' => $accounts,
            'message' => 'Active accounts retrieved successfully'
        ]);
    }

    /**
     * Store a newly created account.
     */
    public function store(StoreChartOfAccountRequest $request): JsonResponse
    {
        try {
            $account = $this->chartOfAccountService->createAccount($request->validated());

            return response()->json([
                'data' => $account,
                'message' => 'Account created successfully'
            ], 201);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Display the specified account.
     */
    public function show(ChartOfAccount $chartOfAccount): JsonResponse
    {
        return response()->json([
            'data' => $chartOfAccount->load('parent', 'children'),
            'message' => 'Account retrieved successfully'
        ]);
    }

    /**
     * Update the specified account.
     */
    public function update(UpdateChartOfAccountRequest $request, ChartOfAccount $chartOfAccount): JsonResponse
    {
        try {
            $updatedAccount = $this->chartOfAccountService->updateAccount(
                $chartOfAccount->id,
                $request->validated()
            );

            return response()->json([
                'data' => $updatedAccount->load('parent', 'children'),
                'message' => 'Account updated successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }
    }

    /**
     * Remove the specified account.
     */
    public function destroy(ChartOfAccount $chartOfAccount): JsonResponse
    {
        try {
            $this->chartOfAccountService->deleteAccount($chartOfAccount->id);

            return response()->json([
                'message' => 'Account deleted successfully'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'message' => $e->getMessage()
            ], 422);
        }
    }
}