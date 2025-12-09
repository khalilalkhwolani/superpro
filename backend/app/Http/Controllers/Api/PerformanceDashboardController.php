<?php

namespace App\Http\Controllers\Api;
use Illuminate\Routing\Controller;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;
use App\Shared\Performance\PerformanceBenchmarkRun;
use App\Shared\Performance\PerformanceBenchmarkComparison;
use App\Shared\Performance\PerformanceBenchmarkAlert;
use App\Shared\Performance\PerformanceBenchmarkResult;
use App\Shared\Performance\PerformanceBenchmarkConfig;

class PerformanceDashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('permission:view-system-monitoring');
    }

    /**
     * Get dashboard overview metrics
     */
    public function overview(Request $request): JsonResponse
    {
        $period = $request->get('period', 30); // days
        $environment = $request->get('environment', app()->environment());

        $data = Cache::remember("performance_dashboard_overview_{$environment}_{$period}", 300, function () use ($period, $environment) {
            return [
                'summary' => $this->getPerformanceSummary($period, $environment),
                'trends' => $this->getPerformanceTrends($period, $environment),
                'alerts' => $this->getRecentAlerts($environment),
                'health_score' => $this->calculateHealthScore($period, $environment),
            ];
        });

        return response()->json($data);
    }

    /**
     * Get benchmark runs list
     */
    public function runs(Request $request): JsonResponse
    {
        $query = PerformanceBenchmarkRun::with('results')
            ->orderBy('created_at', 'desc');

        // Apply filters
        if ($request->has('suite')) {
            $query->where('suite_name', $request->suite);
        }

        if ($request->has('environment')) {
            $query->where('environment', $request->environment);
        }

        if ($request->has('status')) {
            if ($request->status === 'completed') {
                $query->whereNotNull('completed_at');
            } elseif ($request->status === 'running') {
                $query->whereNull('completed_at');
            } elseif ($request->status === 'failed') {
                $query->whereNotNull('completed_at')->where('failed_benchmarks', '>', 0);
            }
        }

        $runs = $query->paginate($request->get('per_page', 15));

        return response()->json($runs);
    }

    /**
     * Get detailed benchmark run information
     */
    public function runDetails(int $runId): JsonResponse
    {
        $run = PerformanceBenchmarkRun::with(['results', 'alerts'])->findOrFail($runId);

        $details = [
            'run' => $run,
            'results' => $run->results->map(function ($result) {
                return [
                    'id' => $result->id,
                    'benchmark_name' => $result->benchmark_name,
                    'category' => $result->category,
                    'status' => $result->status,
                    'avg_time_ms' => $result->avg_time_ms,
                    'p95_time_ms' => $result->p95_time_ms,
                    'avg_memory_mb' => $result->avg_memory_mb,
                    'avg_queries' => $result->avg_queries,
                    'target_status' => $result->target_status,
                    'executed_at' => $result->executed_at,
                ];
            }),
            'alerts' => $run->alerts,
            'comparisons' => $this->getRunComparisons($runId),
        ];

        return response()->json($details);
    }

    /**
     * Get performance trends data
     */
    public function trends(Request $request): JsonResponse
    {
        $period = $request->get('period', 30);
        $metric = $request->get('metric', 'response_time'); // response_time, memory, queries
        $benchmark = $request->get('benchmark');
        $environment = $request->get('environment', app()->environment());

        $trends = $this->getDetailedTrends($period, $metric, $benchmark, $environment);

        return response()->json($trends);
    }

    /**
     * Get benchmark comparisons
     */
    public function comparisons(Request $request): JsonResponse
    {
        $query = PerformanceBenchmarkComparison::with(['currentRun', 'baselineRun'])
            ->orderBy('compared_at', 'desc');

        if ($request->has('benchmark')) {
            $query->where('benchmark_name', $request->benchmark);
        }

        if ($request->has('improved_only')) {
            $query->where('performance_improved', $request->boolean('improved_only'));
        }

        if ($request->has('significant_only')) {
            $query->where('significant_change', $request->boolean('significant_only'));
        }

        $comparisons = $query->paginate($request->get('per_page', 15));

        return response()->json($comparisons);
    }

    /**
     * Get performance alerts
     */
    public function alerts(Request $request): JsonResponse
    {
        $query = PerformanceBenchmarkAlert::with('benchmarkRun')
            ->orderBy('alerted_at', 'desc');

        if ($request->has('severity')) {
            $query->where('severity', $request->severity);
        }

        if ($request->has('acknowledged')) {
            $query->where('acknowledged', $request->boolean('acknowledged'));
        }

        if ($request->has('type')) {
            $query->where('alert_type', $request->type);
        }

        $alerts = $query->paginate($request->get('per_page', 15));

        return response()->json($alerts);
    }

    /**
     * Acknowledge performance alert
     */
    public function acknowledgeAlert(int $alertId, Request $request): JsonResponse
    {
        $alert = PerformanceBenchmarkAlert::findOrFail($alertId);

        $alert->update([
            'acknowledged' => true,
            'acknowledged_at' => now(),
            'acknowledged_by' => auth()->id(),
        ]);

        return response()->json(['message' => 'Alert acknowledged successfully']);
    }

    /**
     * Get performance targets and configuration
     */
    public function targets(Request $request): JsonResponse
    {
        $config = new PerformanceBenchmarkConfig();
        $environment = $request->get('environment', app()->environment());

        $targets = [
            'response_time_targets' => $this->getEnvironmentAdjustedTargets($config, 'response_time', $environment),
            'memory_targets' => $this->getEnvironmentAdjustedTargets($config, 'memory_usage', $environment),
            'query_targets' => $this->getEnvironmentAdjustedTargets($config, 'query_count', $environment),
            'thresholds' => $config->getThreshold('warning', 'response_time_multiplier'),
            'suites' => $config->getAvailableSuites(),
        ];

        return response()->json($targets);
    }

    /**
     * Get performance scorecard
     */
    public function scorecard(Request $request): JsonResponse
    {
        $period = $request->get('period', 30);
        $environment = $request->get('environment', app()->environment());

        $config = new PerformanceBenchmarkConfig();
        $runs = PerformanceBenchmarkRun::forEnvironment($environment)
            ->recent($period)
            ->with('results')
            ->get();

        $scorecard = $config->createScorecard($this->flattenRunResults($runs));

        return response()->json($scorecard);
    }

    /**
     * Get performance summary
     */
    private function getPerformanceSummary(int $period, string $environment): array
    {
        $runs = PerformanceBenchmarkRun::forEnvironment($environment)
            ->recent($period)
            ->get();

        $totalRuns = $runs->count();
        $successfulRuns = $runs->where('failed_benchmarks', 0)->count();
        $successRate = $totalRuns > 0 ? round(($successfulRuns / $totalRuns) * 100, 1) : 0;

        $latestRun = $runs->sortByDesc('completed_at')->first();

        return [
            'total_runs' => $totalRuns,
            'successful_runs' => $successfulRuns,
            'success_rate_percent' => $successRate,
            'latest_run_at' => $latestRun?->completed_at,
            'average_execution_time_ms' => $runs->avg('execution_time_ms'),
            'total_benchmarks_executed' => $runs->sum('total_benchmarks'),
        ];
    }

    /**
     * Get performance trends
     */
    private function getPerformanceTrends(int $period, string $environment): array
    {
        $runs = PerformanceBenchmarkRun::forEnvironment($environment)
            ->recent($period)
            ->orderBy('started_at')
            ->get()
            ->groupBy(function ($run) {
                return $run->started_at->format('Y-m-d');
            });

        $trends = [];
        foreach ($runs as $date => $dateRuns) {
            $trends[] = [
                'date' => $date,
                'run_count' => $dateRuns->count(),
                'avg_response_time_ms' => $dateRuns->avg(function ($run) {
                    return $run->results->avg('avg_time_ms');
                }),
                'success_rate_percent' => $dateRuns->where('failed_benchmarks', 0)->count() / $dateRuns->count() * 100,
            ];
        }

        return $trends;
    }

    /**
     * Get recent alerts
     */
    private function getRecentAlerts(string $environment): array
    {
        return PerformanceBenchmarkAlert::whereHas('benchmarkRun', function ($query) use ($environment) {
                $query->where('environment', $environment);
            })
            ->where('alerted_at', '>=', now()->subDays(7))
            ->orderBy('alerted_at', 'desc')
            ->take(10)
            ->get()
            ->toArray();
    }

    /**
     * Calculate health score
     */
    private function calculateHealthScore(int $period, string $environment): array
    {
        $runs = PerformanceBenchmarkRun::forEnvironment($environment)
            ->recent($period)
            ->get();

        if ($runs->isEmpty()) {
            return ['score' => 0, 'status' => 'unknown'];
        }

        $successRate = $runs->where('failed_benchmarks', 0)->count() / $runs->count();
        $avgScore = $runs->avg('overall_score') ?? 0;

        $healthScore = ($successRate * 0.4 + $avgScore * 0.6) * 100;

        $status = match (true) {
            $healthScore >= 90 => 'excellent',
            $healthScore >= 75 => 'good',
            $healthScore >= 60 => 'fair',
            default => 'poor',
        };

        return [
            'score' => round($healthScore, 1),
            'status' => $status,
            'success_rate' => round($successRate * 100, 1),
            'average_score' => round($avgScore, 1),
        ];
    }

    /**
     * Get run comparisons
     */
    private function getRunComparisons(int $runId): array
    {
        return PerformanceBenchmarkComparison::where('current_run_id', $runId)
            ->orWhere('baseline_run_id', $runId)
            ->with(['currentRun', 'baselineRun'])
            ->get()
            ->toArray();
    }

    /**
     * Get detailed trends
     */
    private function getDetailedTrends(int $period, string $metric, ?string $benchmark, string $environment): array
    {
        $query = PerformanceBenchmarkResult::whereHas('benchmarkRun', function ($q) use ($environment) {
            $q->where('environment', $environment);
        });

        if ($benchmark) {
            $query->where('benchmark_name', $benchmark);
        }

        $results = $query->where('executed_at', '>=', now()->subDays($period))
            ->orderBy('executed_at')
            ->get()
            ->groupBy(function ($result) {
                return $result->executed_at->format('Y-m-d H:00');
            });

        $trends = [];
        foreach ($results as $hour => $hourResults) {
            $metricValue = match ($metric) {
                'response_time' => $hourResults->avg('avg_time_ms'),
                'memory' => $hourResults->avg('avg_memory_mb'),
                'queries' => $hourResults->avg('avg_queries'),
                default => 0,
            };

            $trends[] = [
                'timestamp' => $hour,
                'value' => round($metricValue, 2),
                'sample_count' => $hourResults->count(),
            ];
        }

        return $trends;
    }

    /**
     * Get environment-adjusted targets
     */
    private function getEnvironmentAdjustedTargets(PerformanceBenchmarkConfig $config, string $metric, string $environment): array
    {
        $targets = [];
        $categories = ['api_endpoints', 'database_queries', 'cache_operations', 'business_logic'];

        foreach ($categories as $category) {
            $targets[$category] = [
                'p50_ms' => $config->getTarget($metric, $category, 'p50_ms'),
                'p95_ms' => $config->getTarget($metric, $category, 'p95_ms'),
                'p99_ms' => $config->getTarget($metric, $category, 'p99_ms'),
            ];
        }

        return $targets;
    }

    /**
     * Flatten run results for scorecard
     */
    private function flattenRunResults(Collection $runs): array
    {
        $flattened = [];

        foreach ($runs as $run) {
            foreach ($run->results as $result) {
                $flattened[$result->benchmark_name] = [
                    'name' => $result->benchmark_name,
                    'category' => $result->category,
                    'statistics' => $result->statistics ?? [],
                    'error' => $result->error_message,
                    'timestamp' => $result->executed_at,
                ];
            }
        }

        return $flattened;
    }
}