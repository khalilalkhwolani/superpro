<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Shared\Services\QueueMonitoringService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class QueueMonitoringController extends Controller
{
    private QueueMonitoringService $monitoringService;

    public function __construct(QueueMonitoringService $monitoringService)
    {
        $this->monitoringService = $monitoringService;
        $this->middleware('permission:view-system-monitoring');
    }

    /**
     * Get comprehensive queue statistics
     */
    public function stats(): JsonResponse
    {
        try {
            $stats = $this->monitoringService->getQueueStats();

            return response()->json([
                'success' => true,
                'data' => $stats,
                'timestamp' => now()->toISOString(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve queue statistics',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get statistics for a specific queue
     */
    public function queueStats(string $queue): JsonResponse
    {
        try {
            $stats = $this->monitoringService->getQueueStatsForQueue($queue);

            return response()->json([
                'success' => true,
                'data' => $stats,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Failed to retrieve statistics for queue: {$queue}",
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get failed jobs summary
     */
    public function failedJobs(): JsonResponse
    {
        try {
            $summary = $this->monitoringService->getFailedJobsSummary();

            return response()->json([
                'success' => true,
                'data' => $summary,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve failed jobs summary',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get health alerts
     */
    public function alerts(): JsonResponse
    {
        try {
            $alerts = $this->monitoringService->getHealthAlerts();

            return response()->json([
                'success' => true,
                'data' => $alerts,
                'alert_count' => count($alerts),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve health alerts',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Retry failed jobs for a specific queue
     */
    public function retryFailedJobs(Request $request, string $queue): JsonResponse
    {
        $request->validate([
            'limit' => 'nullable|integer|min:1|max:100',
        ]);

        try {
            $limit = $request->get('limit', 10);
            $retried = $this->monitoringService->retryFailedJobs($queue, $limit);

            return response()->json([
                'success' => true,
                'message' => "Retried {$retried} failed jobs for queue: {$queue}",
                'retried_count' => $retried,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => "Failed to retry failed jobs for queue: {$queue}",
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Clean up old failed jobs
     */
    public function cleanupFailedJobs(Request $request): JsonResponse
    {
        $request->validate([
            'days_old' => 'nullable|integer|min:1|max:365',
        ]);

        try {
            $daysOld = $request->get('days_old', 30);
            $deleted = $this->monitoringService->cleanupFailedJobs($daysOld);

            return response()->json([
                'success' => true,
                'message' => "Cleaned up {$deleted} failed jobs older than {$daysOld} days",
                'deleted_count' => $deleted,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to cleanup failed jobs',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    /**
     * Get queue health dashboard data
     */
    public function dashboard(): JsonResponse
    {
        try {
            $stats = $this->monitoringService->getQueueStats();
            $alerts = $this->monitoringService->getHealthAlerts();
            $failedSummary = $this->monitoringService->getFailedJobsSummary();

            // Calculate overall health
            $criticalQueues = collect($stats)->where('health_status', 'critical')->count();
            $warningQueues = collect($stats)->where('health_status', 'warning')->count();
            $totalPending = collect($stats)->sum('pending_jobs');
            $totalFailed = collect($stats)->sum('failed_jobs');

            $overallHealth = 'healthy';
            if ($criticalQueues > 0) {
                $overallHealth = 'critical';
            } elseif ($warningQueues > 0 || $totalFailed > 10) {
                $overallHealth = 'warning';
            }

            return response()->json([
                'success' => true,
                'data' => [
                    'overall_health' => $overallHealth,
                    'summary' => [
                        'total_queues' => count($stats),
                        'critical_queues' => $criticalQueues,
                        'warning_queues' => $warningQueues,
                        'total_pending_jobs' => $totalPending,
                        'total_failed_jobs' => $totalFailed,
                    ],
                    'queue_stats' => $stats,
                    'alerts' => $alerts,
                    'failed_jobs_summary' => $failedSummary,
                ],
                'timestamp' => now()->toISOString(),
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Failed to retrieve dashboard data',
                'error' => $e->getMessage(),
            ], 500);
        }
    }
}