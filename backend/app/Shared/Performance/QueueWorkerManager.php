<?php

namespace App\Shared\Performance;

use Illuminate\Support\Facades\Process;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

/**
 * Queue worker management and supervision service
 */ 
class QueueWorkerManager
{
    protected array $workerProcesses = [];
    protected array $workerStats = [];

    /**
     * Start queue workers with optimal configuration
     */
    public function startWorkers(array $queues = []): array
    {
        $results = [];

        if (empty($queues)) {
            $queues = array_keys(config('queue.connections', []));
        }

        foreach ($queues as $queue) {
            $results[$queue] = $this->startWorkerForQueue($queue);
        }

        return $results;
    }

    /**
     * Start worker for specific queue
     */
    protected function startWorkerForQueue(string $queue): array
    {
        try {
            $config = config("queue.connections.{$queue}", []);

            if (empty($config) || $config['driver'] !== 'database') {
                return ['status' => 'skipped', 'reason' => 'Unsupported queue driver'];
            }

            // Determine optimal worker count based on queue characteristics
            $workerCount = $this->calculateOptimalWorkerCount($queue, $config);

            $processes = [];
            for ($i = 0; $i < $workerCount; $i++) {
                $process = $this->startSingleWorker($queue, $config, $i);
                if ($process) {
                    $processes[] = $process;
                }
            }

            $this->workerProcesses[$queue] = $processes;

            return [
                'status' => 'started',
                'workers_started' => count($processes),
                'queue' => $queue,
            ];

        } catch (\Exception $e) {
            Log::error('Failed to start worker for queue', [
                'queue' => $queue,
                'error' => $e->getMessage(),
            ]);

            return [
                'status' => 'failed',
                'queue' => $queue,
                'error' => $e->getMessage(),
            ];
        }
    }

    /**
     * Start a single worker process
     */
    protected function startSingleWorker(string $queue, array $config, int $workerId): ?\Symfony\Component\Process\Process
    {
        try {
            $command = $this->buildWorkerCommand($queue, $config);

            $process = Process::start($command);

            Log::info('Started queue worker', [
                'queue' => $queue,
                'worker_id' => $workerId,
                'pid' => $process->getPid(),
                'command' => $command,
            ]);

            return $process;

        } catch (\Exception $e) {
            Log::error('Failed to start single worker', [
                'queue' => $queue,
                'worker_id' => $workerId,
                'error' => $e->getMessage(),
            ]);

            return null;
        }
    }

    /**
     * Build the artisan queue:work command
     */
    protected function buildWorkerCommand(string $queue, array $config): string
    {
        $baseCommand = 'php artisan queue:work';

        $options = [
            "--queue={$queue}",
            "--tries={$config['max_tries'] ?? 3}",
            "--timeout={$config['timeout'] ?? 300}",
            "--sleep={$config['sleep'] ?? 3}",
            "--max-jobs={$config['max_jobs'] ?? 1000}",
            "--memory={$config['memory'] ?? 128}",
            "--max-exceptions={$config['max_exceptions'] ?? 3}",
        ];

        // Add backoff if configured
        if (isset($config['backoff']) && is_array($config['backoff'])) {
            $options[] = '--backoff=' . implode(',', $config['backoff']);
        }

        return $baseCommand . ' ' . implode(' ', $options);
    }

    /**
     * Calculate optimal worker count for queue
     */
    protected function calculateOptimalWorkerCount(string $queue, array $config): int
    {
        // Base worker count on queue priority and expected load
        $baseWorkers = match ($queue) {
            'high-priority' => 3, // More workers for critical operations
            'accounting' => 2,    // Financial operations need reliability
            'inventory' => 2,     // Inventory operations can be intensive
            default => 1,         // Default single worker
        };

        // Adjust based on system resources
        $cpuCores = $this->getCpuCoreCount();
        $availableMemory = $this->getAvailableMemoryGB();

        // Limit workers based on CPU cores (max 2 workers per core)
        $cpuLimited = min($baseWorkers, intval($cpuCores / 2));

        // Limit workers based on memory (assume 256MB per worker)
        $memoryLimited = min($cpuLimited, intval($availableMemory * 1024 / 256));

        return max(1, $memoryLimited);
    }

    /**
     * Get CPU core count
     */
    protected function getCpuCoreCount(): int
    {
        try {
            if (PHP_OS_FAMILY === 'Windows') {
                $output = shell_exec('echo %NUMBER_OF_PROCESSORS%');
                return (int) trim($output);
            } else {
                $output = shell_exec('nproc');
                return (int) trim($output);
            }
        } catch (\Exception $e) {
            return 4; // Default fallback
        }
    }

    /**
     * Get available memory in GB
     */
    protected function getAvailableMemoryGB(): float
    {
        try {
            if (PHP_OS_FAMILY === 'Windows') {
                // Windows memory check
                $output = shell_exec('wmic OS get FreePhysicalMemory /Value');
                if (preg_match('/FreePhysicalMemory=(\d+)/', $output, $matches)) {
                    return (int) $matches[1] / 1024 / 1024; // Convert KB to GB
                }
            } else {
                // Linux/Unix memory check
                $output = shell_exec('free -g | grep Mem');
                $parts = preg_split('/\s+/', trim($output));
                return (float) ($parts[1] ?? 8); // Total memory in GB
            }
        } catch (\Exception $e) {
            // Fallback
        }

        return 8.0; // Default 8GB
    }

    /**
     * Monitor worker health
     */
    public function monitorWorkers(): array
    {
        $status = [];

        foreach ($this->workerProcesses as $queue => $processes) {
            $status[$queue] = [
                'total_workers' => count($processes),
                'running_workers' => 0,
                'failed_workers' => 0,
                'workers' => [],
            ];

            foreach ($processes as $index => $process) {
                $isRunning = $process->isRunning();
                $exitCode = $process->getExitCode();

                $status[$queue]['workers'][] = [
                    'worker_id' => $index,
                    'pid' => $process->getPid(),
                    'running' => $isRunning,
                    'exit_code' => $exitCode,
                    'start_time' => $process->getStartTime(),
                ];

                if ($isRunning) {
                    $status[$queue]['running_workers']++;
                } else {
                    $status[$queue]['failed_workers']++;
                }
            }
        }

        // Cache status for monitoring
        Cache::put('queue_worker_status', $status, now()->addMinutes(5));

        return $status;
    }

    /**
     * Restart failed workers
     */
    public function restartFailedWorkers(): array
    {
        $restarted = [];

        foreach ($this->workerProcesses as $queue => $processes) {
            $failedCount = 0;

            foreach ($processes as $index => $process) {
                if (!$process->isRunning()) {
                    $failedCount++;

                    // Restart the worker
                    $config = config("queue.connections.{$queue}", []);
                    $newProcess = $this->startSingleWorker($queue, $config, $index);

                    if ($newProcess) {
                        $this->workerProcesses[$queue][$index] = $newProcess;
                        $restarted[] = [
                            'queue' => $queue,
                            'worker_id' => $index,
                            'new_pid' => $newProcess->getPid(),
                        ];
                    }
                }
            }

            if ($failedCount > 0) {
                Log::warning('Restarted failed workers', [
                    'queue' => $queue,
                    'failed_count' => $failedCount,
                    'restarted_count' => count($restarted),
                ]);
            }
        }

        return $restarted;
    }

    /**
     * Stop all workers gracefully
     */
    public function stopWorkers(): array
    {
        $stopped = [];

        foreach ($this->workerProcesses as $queue => $processes) {
            foreach ($processes as $index => $process) {
                try {
                    $process->stop(10, SIGTERM); // Graceful stop with 10 second timeout

                    $stopped[] = [
                        'queue' => $queue,
                        'worker_id' => $index,
                        'pid' => $process->getPid(),
                        'stopped_gracefully' => true,
                    ];

                    Log::info('Stopped queue worker gracefully', [
                        'queue' => $queue,
                        'worker_id' => $index,
                        'pid' => $process->getPid(),
                    ]);

                } catch (\Exception $e) {
                    Log::error('Failed to stop worker gracefully', [
                        'queue' => $queue,
                        'worker_id' => $index,
                        'pid' => $process->getPid(),
                        'error' => $e->getMessage(),
                    ]);
                }
            }
        }

        $this->workerProcesses = [];

        return $stopped;
    }

    /**
     * Get worker statistics
     */
    public function getWorkerStats(): array
    {
        return $this->workerStats;
    }

    /**
     * Auto-scale workers based on queue load
     */
    public function autoScaleWorkers(): array
    {
        $queueMonitor = new QueuePerformanceMonitor();
        $queueSizes = $queueMonitor->getQueueSizes();

        $scalingActions = [];

        foreach ($queueSizes as $queue => $size) {
            $currentWorkers = count($this->workerProcesses[$queue] ?? []);
            $recommendedWorkers = $this->calculateOptimalWorkerCount($queue, config("queue.connections.{$queue}", []));

            // Scale up if queue is backed up
            if ($size > 50 && $currentWorkers < $recommendedWorkers) {
                $workersToAdd = min($recommendedWorkers - $currentWorkers, 2); // Max 2 additional workers

                for ($i = 0; $i < $workersToAdd; $i++) {
                    $config = config("queue.connections.{$queue}", []);
                    $process = $this->startSingleWorker($queue, $config, $currentWorkers + $i);

                    if ($process) {
                        $this->workerProcesses[$queue][] = $process;
                        $scalingActions[] = [
                            'action' => 'scale_up',
                            'queue' => $queue,
                            'workers_added' => 1,
                            'new_pid' => $process->getPid(),
                        ];
                    }
                }
            }

            // Scale down if queue is empty and we have extra workers
            elseif ($size === 0 && $currentWorkers > 1) {
                // Keep at least 1 worker
                $workersToRemove = $currentWorkers - 1;

                for ($i = 0; $i < $workersToRemove; $i++) {
                    $lastWorker = array_pop($this->workerProcesses[$queue]);
                    if ($lastWorker) {
                        $lastWorker->stop(30, SIGTERM);
                        $scalingActions[] = [
                            'action' => 'scale_down',
                            'queue' => $queue,
                            'workers_removed' => 1,
                            'pid_stopped' => $lastWorker->getPid(),
                        ];
                    }
                }
            }
        }

        if (!empty($scalingActions)) {
            Log::info('Auto-scaled queue workers', ['actions' => $scalingActions]);
        }

        return $scalingActions;
    }
}