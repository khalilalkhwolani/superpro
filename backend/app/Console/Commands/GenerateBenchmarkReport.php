<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Shared\Performance\PerformanceBenchmarkReport;
use App\Models\PerformanceBenchmarkRun;
use App\Models\PerformanceBenchmarkResult;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;

class GenerateBenchmarkReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'benchmark:report
                          {run_id? : Specific benchmark run ID to report on}
                          {--suite= : Filter by suite name}
                          {--environment= : Filter by environment}
                          {--period=30 : Number of days to look back}
                          {--format=json : Report format (json, html, markdown, pdf)}
                          {--compare : Include comparative analysis}
                          {--baseline= : Specific baseline run ID for comparison}
                          {--output= : Output file path (relative to storage/benchmark_reports)}
                          {--summary : Generate summary report only}
                          {--detailed : Include detailed benchmark results}
                          {--trends : Include performance trends analysis}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate comprehensive performance benchmark reports with comparative analysis';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $runId = $this->argument('run_id');
        $suiteName = $this->option('suite');
        $environment = $this->option('environment') ?? app()->environment();
        $period = (int) $this->option('period');
        $format = $this->option('format');
        $includeComparison = $this->option('compare');
        $baselineRunId = $this->option('baseline');
        $outputPath = $this->option('output');
        $summaryOnly = $this->option('summary');
        $includeDetailed = $this->option('detailed');
        $includeTrends = $this->option('trends');

        $this->info("📊 Generating Performance Benchmark Report");

        try {
            if ($runId) {
                // Generate report for specific run
                $report = $this->generateSingleRunReport($runId, $includeComparison, $baselineRunId);
            } else {
                // Generate aggregate report for period
                $report = $this->generateAggregateReport($suiteName, $environment, $period, $includeTrends);
            }

            if ($summaryOnly) {
                $report = $this->extractSummaryOnly($report);
            }

            // Export report
            $reportGenerator = new PerformanceBenchmarkReport();
            $reportContent = $reportGenerator->exportReport($report, $format);

            // Determine output path
            $filename = $outputPath ?: $this->generateReportFilename($runId, $suiteName, $format);
            $fullPath = 'benchmark_reports/' . $filename;

            // Save report
            Storage::put($fullPath, $reportContent);

            $this->info("✅ Report generated successfully!");
            $this->line("📄 Saved to: storage/app/{$fullPath}");

            // Display summary
            $this->displayReportSummary($report);

            return 0;

        } catch (\Exception $e) {
            $this->error("❌ Report generation failed: " . $e->getMessage());
            return 1;
        }
    }

    /**
     * Generate report for a single benchmark run
     */
    protected function generateSingleRunReport(int $runId, bool $includeComparison, ?int $baselineRunId): array
    {
        $run = PerformanceBenchmarkRun::findOrFail($runId);
        $results = PerformanceBenchmarkResult::where('benchmark_run_id', $runId)->get();

        // Format results for report generator
        $formattedResults = $this->formatBenchmarkResults($results, $run);

        $baselineResults = null;
        if ($includeComparison) {
            $baselineResults = $this->getBaselineResults($run, $baselineRunId);
        }

        $reportGenerator = new PerformanceBenchmarkReport();
        return $reportGenerator->generateReport($formattedResults, $baselineResults);
    }

    /**
     * Generate aggregate report for multiple runs
     */
    protected function generateAggregateReport(?string $suiteName, string $environment, int $period, bool $includeTrends): array
    {
        $query = PerformanceBenchmarkRun::where('environment', $environment)
            ->where('started_at', '>=', now()->subDays($period))
            ->orderBy('started_at', 'desc');

        if ($suiteName) {
            $query->where('suite_name', $suiteName);
        }

        $runs = $query->get();

        if ($runs->isEmpty()) {
            throw new \Exception("No benchmark runs found for the specified criteria");
        }

        $aggregateData = [
            'period' => [
                'start' => $runs->last()->started_at,
                'end' => $runs->first()->completed_at ?? now(),
                'days' => $period,
            ],
            'runs_analyzed' => $runs->count(),
            'suites_covered' => $runs->pluck('suite_name')->unique()->values(),
            'total_benchmarks' => $runs->sum('total_benchmarks'),
            'successful_runs' => $runs->where('failed_benchmarks', 0)->count(),
            'failed_runs' => $runs->where('failed_benchmarks', '>', 0)->count(),
        ];

        // Aggregate performance metrics
        $aggregateData['performance_summary'] = $this->calculateAggregatePerformance($runs);

        // Category breakdown
        $aggregateData['category_breakdown'] = $this->calculateCategoryBreakdown($runs);

        // Trends analysis
        if ($includeTrends) {
            $aggregateData['trends'] = $this->analyzePerformanceTrends($runs);
        }

        // Top issues
        $aggregateData['top_issues'] = $this->identifyTopIssues($runs);

        return [
            'metadata' => [
                'report_type' => 'aggregate',
                'generated_at' => now(),
                'environment' => $environment,
                'suite_filter' => $suiteName,
                'period_days' => $period,
            ],
            'data' => $aggregateData,
        ];
    }

    /**
     * Format benchmark results for report generator
     */
    protected function formatBenchmarkResults(Collection $results, PerformanceBenchmarkRun $run): array
    {
        $formattedResults = [];

        foreach ($results as $result) {
            $formattedResults[$result->benchmark_name] = [
                'name' => $result->benchmark_name,
                'category' => $result->category,
                'status' => $result->status,
                'statistics' => $result->statistics ?? [],
                'error' => $result->error_message,
                'iterations' => $result->iterations,
                'timestamp' => $result->executed_at,
                'options' => $result->options ?? [],
            ];
        }

        return [
            'suite_info' => [
                'name' => $run->suite_name,
                'version' => $run->suite_version,
                'environment' => $run->environment,
            ],
            'execution_time_ms' => $run->execution_time_ms,
            'total_benchmarks' => $run->total_benchmarks,
            'completed_benchmarks' => $run->successful_benchmarks,
            'failed_benchmarks' => $run->failed_benchmarks,
            'results' => $formattedResults,
            'timestamp' => $run->completed_at,
        ];
    }

    /**
     * Get baseline results for comparison
     */
    protected function getBaselineResults(PerformanceBenchmarkRun $currentRun, ?int $baselineRunId): ?array
    {
        if ($baselineRunId) {
            $baselineRun = PerformanceBenchmarkRun::find($baselineRunId);
        } else {
            // Find most recent successful run of the same suite
            $baselineRun = PerformanceBenchmarkRun::where('suite_name', $currentRun->suite_name)
                ->where('environment', $currentRun->environment)
                ->where('id', '!=', $currentRun->id)
                ->whereNotNull('completed_at')
                ->where('successful_benchmarks', '>', 0)
                ->orderBy('completed_at', 'desc')
                ->first();
        }

        if (!$baselineRun) {
            return null;
        }

        $baselineResults = PerformanceBenchmarkResult::where('benchmark_run_id', $baselineRun->id)->get();
        return $this->formatBenchmarkResults($baselineResults, $baselineRun);
    }

    /**
     * Calculate aggregate performance metrics
     */
    protected function calculateAggregatePerformance(Collection $runs): array
    {
        $allResults = PerformanceBenchmarkResult::whereIn('benchmark_run_id', $runs->pluck('id'))
            ->where('status', 'completed')
            ->get();

        if ($allResults->isEmpty()) {
            return ['message' => 'No successful benchmark results found'];
        }

        return [
            'total_runs' => $runs->count(),
            'total_benchmarks_executed' => $allResults->count(),
            'average_response_time_ms' => round($allResults->avg('avg_time_ms'), 2),
            'median_response_time_ms' => round($allResults->median('avg_time_ms'), 2),
            'p95_response_time_ms' => round($this->calculatePercentile($allResults->pluck('avg_time_ms')->toArray(), 95), 2),
            'average_memory_usage_mb' => round($allResults->avg('avg_memory_mb'), 2),
            'average_query_count' => round($allResults->avg('avg_queries'), 2),
            'success_rate_percent' => round(($allResults->count() / $allResults->count()) * 100, 2), // All are successful
        ];
    }

    /**
     * Calculate category breakdown
     */
    protected function calculateCategoryBreakdown(Collection $runs): array
    {
        $categoryStats = PerformanceBenchmarkResult::whereIn('benchmark_run_id', $runs->pluck('id'))
            ->selectRaw('category, COUNT(*) as count, AVG(avg_time_ms) as avg_time, AVG(avg_memory_mb) as avg_memory')
            ->where('status', 'completed')
            ->groupBy('category')
            ->get();

        return $categoryStats->map(function ($stat) {
            return [
                'category' => $stat->category,
                'benchmark_count' => $stat->count,
                'avg_response_time_ms' => round($stat->avg_time, 2),
                'avg_memory_mb' => round($stat->avg_memory, 2),
            ];
        })->toArray();
    }

    /**
     * Analyze performance trends
     */
    protected function analyzePerformanceTrends(Collection $runs): array
    {
        $trends = [];

        // Group runs by date
        $runsByDate = $runs->groupBy(function ($run) {
            return $run->started_at->format('Y-m-d');
        });

        foreach ($runsByDate as $date => $dateRuns) {
            $avgResponseTime = PerformanceBenchmarkResult::whereIn('benchmark_run_id', $dateRuns->pluck('id'))
                ->where('status', 'completed')
                ->avg('avg_time_ms');

            $trends[] = [
                'date' => $date,
                'run_count' => $dateRuns->count(),
                'avg_response_time_ms' => round($avgResponseTime, 2),
            ];
        }

        // Calculate trend direction
        if (count($trends) >= 2) {
            $firstHalf = array_slice($trends, 0, intval(count($trends) / 2));
            $secondHalf = array_slice($trends, intval(count($trends) / 2));

            $firstAvg = collect($firstHalf)->avg('avg_response_time_ms');
            $secondAvg = collect($secondHalf)->avg('avg_response_time_ms');

            $changePercent = $firstAvg > 0 ? (($secondAvg - $firstAvg) / $firstAvg) * 100 : 0;

            $trendsAnalysis = [
                'direction' => $changePercent > 5 ? 'degrading' : ($changePercent < -5 ? 'improving' : 'stable'),
                'change_percent' => round($changePercent, 2),
                'period_days' => count($trends),
            ];
        } else {
            $trendsAnalysis = ['direction' => 'insufficient_data'];
        }

        return [
            'data_points' => $trends,
            'analysis' => $trendsAnalysis,
        ];
    }

    /**
     * Identify top performance issues
     */
    protected function identifyTopIssues(Collection $runs): array
    {
        $issues = [];

        // Slow benchmarks
        $slowBenchmarks = PerformanceBenchmarkResult::whereIn('benchmark_run_id', $runs->pluck('id'))
            ->where('status', 'completed')
            ->where('avg_time_ms', '>', 1000) // Over 1 second
            ->orderBy('avg_time_ms', 'desc')
            ->limit(10)
            ->get();

        $issues['slow_benchmarks'] = $slowBenchmarks->map(function ($result) {
            return [
                'benchmark' => $result->benchmark_name,
                'category' => $result->category,
                'avg_time_ms' => round($result->avg_time_ms, 2),
                'run_id' => $result->benchmark_run_id,
            ];
        });

        // High memory usage
        $memoryHogs = PerformanceBenchmarkResult::whereIn('benchmark_run_id', $runs->pluck('id'))
            ->where('status', 'completed')
            ->where('avg_memory_mb', '>', 50) // Over 50MB
            ->orderBy('avg_memory_mb', 'desc')
            ->limit(10)
            ->get();

        $issues['high_memory_usage'] = $memoryHogs->map(function ($result) {
            return [
                'benchmark' => $result->benchmark_name,
                'category' => $result->category,
                'avg_memory_mb' => round($result->avg_memory_mb, 2),
                'run_id' => $result->benchmark_run_id,
            ];
        });

        // Failed benchmarks
        $failedRuns = $runs->where('failed_benchmarks', '>', 0);
        $issues['failed_runs'] = $failedRuns->map(function ($run) {
            return [
                'run_id' => $run->id,
                'suite_name' => $run->suite_name,
                'failed_count' => $run->failed_benchmarks,
                'started_at' => $run->started_at,
            ];
        });

        return $issues;
    }

    /**
     * Extract summary only from full report
     */
    protected function extractSummaryOnly(array $report): array
    {
        return [
            'metadata' => $report['metadata'] ?? [],
            'summary' => $report['summary'] ?? [],
            'alerts' => $report['alerts'] ?? [],
            'generated_at' => now(),
        ];
    }

    /**
     * Generate report filename
     */
    protected function generateReportFilename(?int $runId, ?string $suiteName, string $format): string
    {
        $timestamp = now()->format('Y-m-d_H-i-s');

        if ($runId) {
            return "benchmark_run_{$runId}_{$timestamp}.{$format}";
        } elseif ($suiteName) {
            return "benchmark_suite_{$suiteName}_{$timestamp}.{$format}";
        } else {
            return "benchmark_aggregate_{$timestamp}.{$format}";
        }
    }

    /**
     * Display report summary
     */
    protected function displayReportSummary(array $report): void
    {
        $this->newLine();
        $this->info("📈 Report Summary:");

        if (isset($report['summary'])) {
            $summary = $report['summary'];
            $this->line("  Total Benchmarks: {$summary['total_benchmarks']}");
            $this->line("  Success Rate: {$summary['success_rate_percent']}%");
            $this->line("  Average Response Time: {$summary['average_response_time_ms']}ms");
            $this->line("  P95 Response Time: {$summary['p95_response_time_ms']}ms");
        }

        if (isset($report['data'])) {
            $data = $report['data'];
            $this->line("  Period: {$data['period']['days']} days");
            $this->line("  Runs Analyzed: {$data['runs_analyzed']}");
            $this->line("  Suites Covered: " . implode(', ', $data['suites_covered'] ?? []));
        }

        if (isset($report['alerts']) && !empty($report['alerts'])) {
            $this->newLine();
            $this->warn("🚨 Alerts: " . count($report['alerts']));
        }
    }

    /**
     * Calculate percentile
     */
    protected function calculatePercentile(array $values, float $percentile): float
    {
        sort($values);
        $index = ($percentile / 100) * (count($values) - 1);

        if ($index === floor($index)) {
            return $values[$index];
        }

        $lower = floor($index);
        $upper = ceil($index);
        $weight = $index - $lower;

        return $values[$lower] * (1 - $weight) + $values[$upper] * $weight;
    }
}