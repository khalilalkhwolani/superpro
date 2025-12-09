<?php

namespace App\Shared\Performance;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Queue;
use Illuminate\Support\Collection;

/**
 * Queue performance monitoring service for tracking queue health and performance
 */
class QueuePerformanceMonitor
{
    protected array $metrics = [];
    protected float $startTime;
    protected array $queueStats = [];

    public function __construct()
    {
        $this->startTime = microtime(true);
    }

    /**
     * Get queue sizes for all configured queues
     */
    public function getQueueSizes(): array
    {
        $queues = config('queue.connections', []);
        $sizes = [];

        foreach ($queues as $connectionName => $connection) {
            if ($connection['driver'] === 'database') {
                $sizes[$connectionName] = $this->getDatabaseQueueSize($connection);
            }
        }

        return $sizes;
    }

    /**
     * Get size of a specific database queue
     */
    protected function getDatabaseQueueSize(array $connection): int
    {
        try {
            $table = $connection['table'] ?? 'jobs';
            $queue = $connection['queue'] ?? 'default';

            return DB::table($table)
                ->where('queue', $queue)
                ->whereNull('reserved_at')
                ->count();
        } catch (\Exception $e) {
            Log::error('Failed to get queue size', [
                'connection' => $connection,
                'error' => $e->getMessage(),
            ]);
            return 0;
        }
    }

    /**
     * Get failed jobs count
     */
    public function getFailedJobsCount(): int
    {
        try {
            return DB::table('failed_jobs')->count();
        } catch (\Exception $e) {
            Log::error('Failed to get failed jobs count', [
                'error' => $e->getMessage(),
            ]);
            return 0;
        }
    }

    /**
     * Get processing statistics
     */
    public function getProcessingStats(): array
    {
        $queues = config('queue.connections', []);
        $stats = [];

        foreach ($queues as $connectionName => $connection) {
            if ($connection['driver'] === 'database') {
                $stats[$connectionName] = $this->getDatabaseProcessingStats($connection);
            }
        }

        return $stats;
    }

    /**
     * Get processing stats for database queue
     */
    protected function getDatabaseProcessingStats(array $connection): array
    {
        try {
            $table = $connection['table'] ?? 'jobs';

            $totalJobs = DB::table($table)->count();
            $pendingJobs = DB::table($table)->whereNull('reserved_at')->count();
            $processingJobs = DB::table($table)->whereNotNull('reserved_at')->whereNull('completed_at')->count();
            $completedJobs = DB::table($table)->whereNotNull('completed_at')->count();

            // Calculate throughput (jobs per minute) - last hour
            $completedLastHour = DB::table($table)
                ->where('completed_at', '>=', now()->subHour())
                ->count();

            $throughputPerMinute = $completedLastHour / 60;

            return [
                'total_jobs' => $totalJobs,
                'pending_jobs' => $pendingJobs,
                'processing_jobs' => $processingJobs,
                'completed_jobs' => $completedJobs,
                'throughput_per_minute' => round($throughputPerMinute, 2),
                'queue_health_percentage' => $totalJobs > 0 ? round(($completedJobs / $totalJobs) * 100, 2) : 100,
            ];
        } catch (\Exception $e) {
            Log::error('Failed to get processing stats', [
                'connection' => $connection,
                'error' => $e->getMessage(),
            ]);
            return [
                'total_jobs' => 0,
                'pending_jobs' => 0,
                'processing_jobs' => 0,
                'completed_jobs' => 0,
                'throughput_per_minute' => 0,
                'queue_health_percentage' => 100,
            ];
        }
    }

    /**
     * Get worker performance metrics
     */
    public function getWorkerPerformance(): array
    {
        // This would require tracking worker processes
        // For now, return basic metrics
        return [
            'active_workers' => $this->getActiveWorkerCount(),
            'memory_usage_mb' => memory_get_peak_usage(true) / 1024 / 1024,
            'cpu_usage_percentage' => $this->getCpuUsage(),
        ];
    }

    /**
     * Get estimated active worker count (simplified)
     */
    protected function getActiveWorkerCount(): int
    {
        // This is a simplified estimation
        // In production, you'd track actual worker processes
        try {
            $processingJobs = 0;
            $queues = config('queue.connections', []);

            foreach ($queues as $connection) {
                if ($connection['driver'] === 'database') {
                    $table = $connection['table'] ?? 'jobs';
                    $processingJobs += DB::table($table)
                        ->whereNotNull('reserved_at')
                        ->whereNull('completed_at')
                        ->count();
                }
            }

            // Estimate workers based on processing jobs (rough approximation)
            return max(1, ceil($processingJobs / 10)); // Assume 10 jobs per worker
        } catch (\Exception $e) {
            return 1;
        }
    }

    /**
     * Get CPU usage (simplified)
     */
    protected function getCpuUsage(): float
    {
        // This is a basic implementation
        // In production, you'd use system monitoring tools
        return 0.0; // Placeholder
    }

    /**
     * Get comprehensive queue performance report
     */
    public function getQueuePerformanceReport(): array
    {
        $executionTime = round((microtime(true) - $this->startTime) * 1000, 2);

        return [
            'execution_time_ms' => $executionTime,
            'timestamp' => now(),
            'queue_sizes' => $this->getQueueSizes(),
            'processing_stats' => $this->getProcessingStats(),
            'failed_jobs_count' => $this->getFailedJobsCount(),
            'worker_performance' => $this->getWorkerPerformance(),
            'alerts' => $this->checkAlerts(),
        ];
    }

    /**
     * Check for performance alerts
     */
    public function checkAlerts(): array
    {
        $alerts = [];
        $config = config('queue.monitoring.alerts', []);

        $queueSizes = $this->getQueueSizes();
        $failedCount = $this->getFailedJobsCount();

        // Check queue size alerts
        foreach ($queueSizes as $queue => $size) {
            if ($size > ($config['queue_size_threshold'] ?? 100)) {
                $alerts[] = [
                    'type' => 'queue_size',
                    'queue' => $queue,
                    'severity' => 'warning',
                    'message' => "Queue '{$queue}' has {$size} pending jobs (threshold: " . ($config['queue_size_threshold'] ?? 100) . ")",
                ];
            }
        }

        // Check failed jobs alert
        if ($failedCount > 10) { // Arbitrary threshold
            $alerts[] = [
                'type' => 'failed_jobs',
                'severity' => 'error',
                'message' => "High number of failed jobs: {$failedCount}",
            ];
        }

        return $alerts;
    }

    /**
     * Log queue performance issues
     */
    public function logQueuePerformanceIssues(): void
    {
        $report = $this->getQueuePerformanceReport();
        $alerts = $report['alerts'];

        foreach ($alerts as $alert) {
            $level = $alert['severity'] === 'error' ? 'error' : 'warning';
            Log::{$level}('Queue performance alert', $alert);
        }

        // Log general performance metrics
        Log::info('Queue performance report', [
            'queue_sizes' => $report['queue_sizes'],
            'processing_stats' => $report['processing_stats'],
            'failed_jobs' => $report['failed_jobs_count'],
        ]);
    }

    /**
     * Get queue health score (0-100)
     */
    public function getQueueHealthScore(): float
    {
        $stats = $this->getProcessingStats();
        $failedCount = $this->getFailedJobsCount();

        $totalQueues = count($stats);
        if ($totalQueues === 0) return 100.0;

        $totalHealth = 0;
        foreach ($stats as $queueStats) {
            $totalHealth += $queueStats['queue_health_percentage'] ?? 100;
        }

        $averageHealth = $totalHealth / $totalQueues;

        // Penalize for failed jobs
        $failedPenalty = min($failedCount * 2, 50); // Max 50 point penalty

        return max(0, $averageHealth - $failedPenalty);
    }
}