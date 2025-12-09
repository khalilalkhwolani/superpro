<?php

namespace App\Shared\Performance;

use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Cache;
use App\Notifications\QueueHealthAlert;

/**
 * Queue health check service for monitoring and alerting
 */
class QueueHealthChecker
{
    protected QueuePerformanceMonitor $performanceMonitor;
    protected QueueWorkerManager $workerManager;

    public function __construct(
        QueuePerformanceMonitor $performanceMonitor,
        QueueWorkerManager $workerManager
    ) {
        $this->performanceMonitor = $performanceMonitor;
        $this->workerManager = $workerManager;
    }

    /**
     * Perform comprehensive health check
     */
    public function performHealthCheck(): array
    {
        $healthReport = [
            'timestamp' => now(),
            'overall_status' => 'healthy',
            'checks' => [],
            'alerts' => [],
            'recommendations' => [],
        ];

        // Queue size check
        $queueSizeCheck = $this->checkQueueSizes();
        $healthReport['checks']['queue_sizes'] = $queueSizeCheck;

        // Processing performance check
        $processingCheck = $this->checkProcessingPerformance();
        $healthReport['checks']['processing_performance'] = $processingCheck;

        // Worker health check
        $workerCheck = $this->checkWorkerHealth();
        $healthReport['checks']['worker_health'] = $workerCheck;

        // Memory usage check
        $memoryCheck = $this->checkMemoryUsage();
        $healthReport['checks']['memory_usage'] = $memoryCheck;

        // Failed jobs check
        $failedJobsCheck = $this->checkFailedJobs();
        $healthReport['checks']['failed_jobs'] = $failedJobsCheck;

        // Determine overall status
        $healthReport['overall_status'] = $this->determineOverallStatus($healthReport['checks']);

        // Generate alerts
        $healthReport['alerts'] = $this->generateAlerts($healthReport['checks']);

        // Generate recommendations
        $healthReport['recommendations'] = $this->generateRecommendations($healthReport['checks']);

        // Cache health report
        Cache::put('queue_health_report', $healthReport, now()->addMinutes(5));

        // Log health check results
        $this->logHealthCheck($healthReport);

        // Send alerts if necessary
        $this->sendAlertsIfNeeded($healthReport['alerts']);

        return $healthReport;
    }

    /**
     * Check queue sizes
     */
    protected function checkQueueSizes(): array
    {
        $queueSizes = $this->performanceMonitor->getQueueSizes();
        $config = config('queue.monitoring.alerts', []);

        $check = [
            'status' => 'healthy',
            'queues' => $queueSizes,
            'issues' => [],
        ];

        foreach ($queueSizes as $queue => $size) {
            $threshold = $config['queue_size_threshold'] ?? 100;

            if ($size > $threshold) {
                $check['status'] = 'warning';
                $check['issues'][] = [
                    'queue' => $queue,
                    'size' => $size,
                    'threshold' => $threshold,
                    'severity' => 'high',
                ];
            }
        }

        return $check;
    }

    /**
     * Check processing performance
     */
    protected function checkProcessingPerformance(): array
    {
        $processingStats = $this->performanceMonitor->getProcessingStats();
        $config = config('queue.monitoring.alerts', []);

        $check = [
            'status' => 'healthy',
            'stats' => $processingStats,
            'issues' => [],
        ];

        foreach ($processingStats as $queue => $stats) {
            $healthScore = $stats['queue_health_percentage'] ?? 100;

            if ($healthScore < 80) {
                $check['status'] = 'warning';
                $check['issues'][] = [
                    'queue' => $queue,
                    'health_score' => $healthScore,
                    'severity' => $healthScore < 50 ? 'critical' : 'high',
                ];
            }

            // Check throughput
            $throughput = $stats['throughput_per_minute'] ?? 0;
            if ($throughput < 1) { // Less than 1 job per minute
                $check['issues'][] = [
                    'queue' => $queue,
                    'throughput' => $throughput,
                    'severity' => 'medium',
                ];
            }
        }

        return $check;
    }

    /**
     * Check worker health
     */
    protected function checkWorkerHealth(): array
    {
        $workerStatus = $this->workerManager->monitorWorkers();

        $check = [
            'status' => 'healthy',
            'workers' => $workerStatus,
            'issues' => [],
        ];

        foreach ($workerStatus as $queue => $status) {
            $runningWorkers = $status['running_workers'] ?? 0;
            $totalWorkers = $status['total_workers'] ?? 0;

            if ($totalWorkers === 0) {
                $check['status'] = 'critical';
                $check['issues'][] = [
                    'queue' => $queue,
                    'issue' => 'no_workers_running',
                    'severity' => 'critical',
                ];
            } elseif ($runningWorkers === 0 && $totalWorkers > 0) {
                $check['status'] = 'critical';
                $check['issues'][] = [
                    'queue' => $queue,
                    'issue' => 'all_workers_failed',
                    'severity' => 'critical',
                ];
            } elseif ($runningWorkers < $totalWorkers) {
                $check['status'] = 'warning';
                $check['issues'][] = [
                    'queue' => $queue,
                    'running' => $runningWorkers,
                    'total' => $totalWorkers,
                    'severity' => 'medium',
                ];
            }
        }

        return $check;
    }

    /**
     * Check memory usage
     */
    protected function checkMemoryUsage(): array
    {
        $config = config('queue.monitoring.alerts', []);
        $memoryThreshold = $config['memory_threshold'] ?? 512; // MB

        $currentMemory = memory_get_peak_usage(true) / 1024 / 1024; // MB

        $check = [
            'status' => 'healthy',
            'current_memory_mb' => round($currentMemory, 2),
            'threshold_mb' => $memoryThreshold,
            'issues' => [],
        ];

        if ($currentMemory > $memoryThreshold) {
            $check['status'] = 'warning';
            $check['issues'][] = [
                'type' => 'high_memory_usage',
                'current' => $currentMemory,
                'threshold' => $memoryThreshold,
                'severity' => $currentMemory > ($memoryThreshold * 1.5) ? 'critical' : 'high',
            ];
        }

        return $check;
    }

    /**
     * Check failed jobs
     */
    protected function checkFailedJobs(): array
    {
        $failedCount = $this->performanceMonitor->getFailedJobsCount();

        $check = [
            'status' => 'healthy',
            'failed_jobs_count' => $failedCount,
            'issues' => [],
        ];

        if ($failedCount > 10) {
            $check['status'] = 'warning';
            $check['issues'][] = [
                'type' => 'high_failed_jobs',
                'count' => $failedCount,
                'severity' => $failedCount > 50 ? 'critical' : 'high',
            ];
        }

        return $check;
    }

    /**
     * Determine overall health status
     */
    protected function determineOverallStatus(array $checks): string
    {
        $statuses = array_column($checks, 'status');

        if (in_array('critical', $statuses)) {
            return 'critical';
        }

        if (in_array('warning', $statuses)) {
            return 'warning';
        }

        return 'healthy';
    }

    /**
     * Generate alerts from check results
     */
    protected function generateAlerts(array $checks): array
    {
        $alerts = [];

        foreach ($checks as $checkType => $check) {
            if (!empty($check['issues'])) {
                foreach ($check['issues'] as $issue) {
                    $alerts[] = [
                        'type' => $checkType,
                        'severity' => $issue['severity'],
                        'message' => $this->formatAlertMessage($checkType, $issue),
                        'data' => $issue,
                        'timestamp' => now(),
                    ];
                }
            }
        }

        return $alerts;
    }

    /**
     * Format alert message
     */
    protected function formatAlertMessage(string $type, array $issue): string
    {
        return match ($type) {
            'queue_sizes' => "Queue '{$issue['queue']}' has {$issue['size']} pending jobs (threshold: {$issue['threshold']})",
            'processing_performance' => "Queue '{$issue['queue']}' health score: {$issue['health_score']}%",
            'worker_health' => match ($issue['issue'] ?? '') {
                'no_workers_running' => "No workers running for queue '{$issue['queue']}'",
                'all_workers_failed' => "All workers failed for queue '{$issue['queue']}'",
                default => "Worker issues in queue '{$issue['queue']}': {$issue['running']}/{$issue['total']} running",
            },
            'memory_usage' => "High memory usage: {$issue['current']}MB (threshold: {$issue['threshold']}MB)",
            'failed_jobs' => "High failed jobs count: {$issue['count']}",
            default => "Queue health issue: " . json_encode($issue),
        };
    }

    /**
     * Generate recommendations
     */
    protected function generateRecommendations(array $checks): array
    {
        $recommendations = [];

        foreach ($checks as $checkType => $check) {
            if (!empty($check['issues'])) {
                $recommendations = array_merge($recommendations, $this->getRecommendationsForCheck($checkType, $check['issues']));
            }
        }

        return array_unique($recommendations);
    }

    /**
     * Get recommendations for specific check
     */
    protected function getRecommendationsForCheck(string $type, array $issues): array
    {
        $recommendations = [];

        foreach ($issues as $issue) {
            switch ($type) {
                case 'queue_sizes':
                    $recommendations[] = "Consider increasing workers for queue '{$issue['queue']}' or optimizing job processing";
                    break;
                case 'processing_performance':
                    $recommendations[] = "Review and optimize job processing in queue '{$issue['queue']}'";
                    break;
                case 'worker_health':
                    if (isset($issue['issue']) && $issue['issue'] === 'no_workers_running') {
                        $recommendations[] = "Start queue workers for '{$issue['queue']}' queue";
                    } else {
                        $recommendations[] = "Restart failed workers for queue '{$issue['queue']}'";
                    }
                    break;
                case 'memory_usage':
                    $recommendations[] = "Increase memory limit or optimize memory usage in jobs";
                    break;
                case 'failed_jobs':
                    $recommendations[] = "Review failed jobs and fix underlying issues";
                    break;
            }
        }

        return $recommendations;
    }

    /**
     * Log health check results
     */
    protected function logHealthCheck(array $healthReport): void
    {
        $status = $healthReport['overall_status'];
        $alertCount = count($healthReport['alerts']);

        $message = "Queue health check completed - Status: {$status}, Alerts: {$alertCount}";

        match ($status) {
            'critical' => Log::emergency($message, $healthReport),
            'warning' => Log::warning($message, $healthReport),
            default => Log::info($message, $healthReport),
        };
    }

    /**
     * Send alerts if needed
     */
    protected function sendAlertsIfNeeded(array $alerts): void
    {
        if (empty($alerts)) {
            return;
        }

        $criticalAlerts = array_filter($alerts, fn($alert) => $alert['severity'] === 'critical');
        $highAlerts = array_filter($alerts, fn($alert) => $alert['severity'] === 'high');

        if (!empty($criticalAlerts) || !empty($highAlerts)) {
            // Send notification to administrators
            // Notification::send($administrators, new QueueHealthAlert($alerts));
            Log::warning('Queue health alerts generated', ['alerts' => $alerts]);
        }
    }

    /**
     * Get cached health report
     */
    public function getCachedHealthReport(): ?array
    {
        return Cache::get('queue_health_report');
    }

    /**
     * Force health check and return results
     */
    public function forceHealthCheck(): array
    {
        Cache::forget('queue_health_report');
        return $this->performHealthCheck();
    }
}