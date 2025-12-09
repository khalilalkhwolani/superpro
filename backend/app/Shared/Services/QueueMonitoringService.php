<?php

namespace App\Shared\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Collection;

class QueueMonitoringService
{
    /**
     * Get queue statistics for all configured queues
     */
    public function getQueueStats(): array
    {
        $queues = [
            'default', 'sales', 'purchasing', 'inventory',
            'accounting', 'humanresources', 'high-priority', 'dead-letter'
        ];

        $stats = [];

        foreach ($queues as $queue) {
            $stats[$queue] = $this->getQueueStatsForQueue($queue);
        }

        return $stats;
    }

    /**
     * Get statistics for a specific queue
     */
    public function getQueueStatsForQueue(string $queue): array
    {
        try {
            // Get pending jobs count
            $pendingCount = DB::table('jobs')
                ->where('queue', $queue)
                ->count();

            // Get failed jobs count for this queue
            $failedCount = DB::table('failed_jobs')
                ->where('queue', $queue)
                ->count();

            // Get processing stats (jobs processed in last hour)
            $processedLastHour = DB::table('job_batches')
                ->where('created_at', '>=', now()->subHour())
                ->where('finished_at', '!=', null)
                ->count();

            // Calculate average processing time
            $avgProcessingTime = $this->getAverageProcessingTime($queue);

            return [
                'queue' => $queue,
                'pending_jobs' => $pendingCount,
                'failed_jobs' => $failedCount,
                'processed_last_hour' => $processedLastHour,
                'avg_processing_time' => $avgProcessingTime,
                'health_status' => $this->getQueueHealthStatus($pendingCount, $failedCount),
                'last_updated' => now()->toISOString(),
            ];
        } catch (\Exception $e) {
            Log::error("Failed to get queue stats for {$queue}: " . $e->getMessage());

            return [
                'queue' => $queue,
                'error' => $e->getMessage(),
                'health_status' => 'error',
                'last_updated' => now()->toISOString(),
            ];
        }
    }

    /**
     * Get failed jobs summary
     */
    public function getFailedJobsSummary(): array
    {
        try {
            $failedJobs = DB::table('failed_jobs')
                ->select('queue', 'failed_at', 'exception')
                ->orderBy('failed_at', 'desc')
                ->limit(100)
                ->get()
                ->groupBy('queue');

            $summary = [];

            foreach ($failedJobs as $queue => $jobs) {
                $summary[$queue] = [
                    'count' => $jobs->count(),
                    'latest_failure' => $jobs->first()->failed_at,
                    'error_types' => $this->categorizeErrors($jobs),
                ];
            }

            return $summary;
        } catch (\Exception $e) {
            Log::error('Failed to get failed jobs summary: ' . $e->getMessage());
            return ['error' => $e->getMessage()];
        }
    }

    /**
     * Get queue health alerts
     */
    public function getHealthAlerts(): array
    {
        $alerts = [];
        $stats = $this->getQueueStats();

        foreach ($stats as $queue => $stat) {
            if ($stat['health_status'] === 'critical') {
                $alerts[] = [
                    'type' => 'critical',
                    'queue' => $queue,
                    'message' => "Queue {$queue} has {$stat['pending_jobs']} pending jobs and {$stat['failed_jobs']} failed jobs",
                    'timestamp' => now()->toISOString(),
                ];
            } elseif ($stat['health_status'] === 'warning') {
                $alerts[] = [
                    'type' => 'warning',
                    'queue' => $queue,
                    'message' => "Queue {$queue} has high job count: {$stat['pending_jobs']} pending",
                    'timestamp' => now()->toISOString(),
                ];
            }
        }

        return $alerts;
    }

    /**
     * Clean up old failed jobs
     */
    public function cleanupFailedJobs(int $daysOld = 30): int
    {
        try {
            $deleted = DB::table('failed_jobs')
                ->where('failed_at', '<', now()->subDays($daysOld))
                ->delete();

            Log::info("Cleaned up {$deleted} failed jobs older than {$daysOld} days");
            return $deleted;
        } catch (\Exception $e) {
            Log::error('Failed to cleanup failed jobs: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Retry failed jobs for a specific queue
     */
    public function retryFailedJobs(string $queue, int $limit = 10): int
    {
        try {
            $failedJobs = DB::table('failed_jobs')
                ->where('queue', $queue)
                ->orderBy('failed_at', 'desc')
                ->limit($limit)
                ->get();

            $retried = 0;
            foreach ($failedJobs as $job) {
                // Re-queue the job (simplified - in real implementation you'd need to reconstruct the job)
                // This is a basic implementation
                DB::table('jobs')->insert([
                    'queue' => $job->queue,
                    'payload' => $job->payload,
                    'attempts' => 0,
                    'reserved_at' => null,
                    'available_at' => now()->timestamp,
                    'created_at' => now()->timestamp,
                ]);

                // Remove from failed jobs
                DB::table('failed_jobs')->where('id', $job->id)->delete();
                $retried++;
            }

            Log::info("Retried {$retried} failed jobs for queue {$queue}");
            return $retried;
        } catch (\Exception $e) {
            Log::error('Failed to retry failed jobs: ' . $e->getMessage());
            return 0;
        }
    }

    /**
     * Get average processing time for a queue
     */
    private function getAverageProcessingTime(string $queue): float
    {
        try {
            $result = DB::table('job_batches')
                ->selectRaw('AVG(TIMESTAMPDIFF(SECOND, created_at, finished_at)) as avg_time')
                ->where('finished_at', '!=', null)
                ->where('created_at', '>=', now()->subDay())
                ->first();

            return round($result->avg_time ?? 0, 2);
        } catch (\Exception $e) {
            return 0.0;
        }
    }

    /**
     * Determine queue health status
     */
    private function getQueueHealthStatus(int $pendingCount, int $failedCount): string
    {
        $config = config('queue.monitoring');

        if ($failedCount > ($config['alerts']['failure_rate_threshold'] * 100) ||
            $pendingCount > $config['alerts']['queue_size_threshold']) {
            return 'critical';
        }

        if ($pendingCount > ($config['alerts']['queue_size_threshold'] * 0.7)) {
            return 'warning';
        }

        return 'healthy';
    }

    /**
     * Categorize error types from failed jobs
     */
    private function categorizeErrors(Collection $jobs): array
    {
        $categories = [];

        foreach ($jobs as $job) {
            $exception = $job->exception;

            if (str_contains($exception, 'Database')) {
                $categories['database'] = ($categories['database'] ?? 0) + 1;
            } elseif (str_contains($exception, 'Network') || str_contains($exception, 'Connection')) {
                $categories['network'] = ($categories['network'] ?? 0) + 1;
            } elseif (str_contains($exception, 'Validation')) {
                $categories['validation'] = ($categories['validation'] ?? 0) + 1;
            } else {
                $categories['other'] = ($categories['other'] ?? 0) + 1;
            }
        }

        return $categories;
    }
}