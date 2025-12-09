<?php

namespace App\Domains\HumanResources\Controllers;

use App\Http\Controllers\Controller;
use App\Models\AuditLog;
use App\Services\AuditService;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;

class AuditLogController extends Controller
{
    protected $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
        $this->middleware('permission:view-audit-logs');
    }

    /**
     * Display a listing of audit logs.
     */
    public function index(Request $request): JsonResponse
    {
        $query = AuditLog::with(['user'])
            ->orderBy('created_at', 'desc');

        // Filter by action
        if ($request->has('action')) {
            $query->where('action', $request->action);
        }

        // Filter by user
        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        // Filter by date range
        if ($request->has('from_date')) {
            $query->where('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->where('created_at', '<=', $request->to_date);
        }

        // Filter by model
        if ($request->has('model_type')) {
            $query->where('model_type', $request->model_type);
        }

        $logs = $query->paginate($request->get('per_page', 50));

        return response()->json([
            'data' => $logs->items(),
            'meta' => [
                'total' => $logs->total(),
                'per_page' => $logs->perPage(),
                'current_page' => $logs->currentPage(),
                'last_page' => $logs->lastPage(),
            ]
        ]);
    }

    /**
     * Display the specified audit log.
     */
    public function show(AuditLog $auditLog): JsonResponse
    {
        return response()->json([
            'data' => $auditLog->load(['user', 'model'])
        ]);
    }

    /**
     * Get audit statistics.
     */
    public function statistics(Request $request): JsonResponse
    {
        $fromDate = $request->get('from_date', now()->subDays(30));
        $toDate = $request->get('to_date', now());

        $stats = [
            'total_logs' => AuditLog::whereBetween('created_at', [$fromDate, $toDate])->count(),
            'actions' => AuditLog::selectRaw('action, COUNT(*) as count')
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->groupBy('action')
                ->orderBy('count', 'desc')
                ->get(),
            'top_users' => AuditLog::selectRaw('user_id, COUNT(*) as count')
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->whereNotNull('user_id')
                ->groupBy('user_id')
                ->orderBy('count', 'desc')
                ->with('user:id,full_name')
                ->limit(10)
                ->get(),
            'failed_logins' => AuditLog::where('action', 'failed_login')
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->count(),
            'recent_activity' => AuditLog::with(['user:id,full_name'])
                ->whereBetween('created_at', [$fromDate, $toDate])
                ->orderBy('created_at', 'desc')
                ->limit(20)
                ->get()
        ];

        return response()->json(['data' => $stats]);
    }

    /**
     * Get audit logs for a specific model.
     */
    public function modelHistory(Request $request, string $modelType, int $modelId): JsonResponse
    {
        $logs = $this->auditService->getModelHistory($modelType, $modelId, $request->get('limit', 50));

        return response()->json(['data' => $logs]);
    }

    /**
     * Get audit logs for a specific user.
     */
    public function userActivity(Request $request, int $userId): JsonResponse
    {
        $logs = $this->auditService->getUserActivity($userId, $request->get('limit', 50));

        return response()->json(['data' => $logs]);
    }

    /**
     * Export audit logs.
     */
    public function export(Request $request): JsonResponse
    {
        // This would typically generate a CSV/Excel file
        // For now, return JSON data
        $query = AuditLog::with(['user'])
            ->orderBy('created_at', 'desc');

        // Apply same filters as index
        if ($request->has('action')) {
            $query->where('action', $request->action);
        }

        if ($request->has('user_id')) {
            $query->where('user_id', $request->user_id);
        }

        if ($request->has('from_date')) {
            $query->where('created_at', '>=', $request->from_date);
        }

        if ($request->has('to_date')) {
            $query->where('created_at', '<=', $request->to_date);
        }

        $logs = $query->limit(10000)->get(); // Limit for performance

        return response()->json([
            'data' => $logs,
            'message' => 'Audit logs exported successfully'
        ]);
    }
}
