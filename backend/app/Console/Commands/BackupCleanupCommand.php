<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class BackupCleanupCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:cleanup
                          {--days=30 : Delete backups older than N days}
                          {--type=all : Cleanup specific type (all, database, files)}
                          {--dry-run : Show what would be deleted without actually deleting}
                          {--force : Skip confirmation prompt}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up old backup files to manage storage space';

    /**
     * Cleanup statistics
     */
    protected array $stats = [
        'scanned' => 0,
        'deleted' => 0,
        'space_freed' => 0,
        'errors' => 0
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $days = (int) $this->option('days');
        $type = $this->option('type');
        $dryRun = $this->option('dry-run');
        $force = $this->option('force');

        $this->info("🧹 Starting backup cleanup...");
        $this->info("Cleaning backups older than {$days} days (type: {$type})");

        if ($dryRun) {
            $this->warn("🔍 DRY RUN MODE - No files will be actually deleted");
        }

        if (!$force && !$dryRun) {
            if (!$this->confirm("This will permanently delete backups older than {$days} days. Continue?")) {
                $this->info("Cleanup cancelled.");
                return 0;
            }
        }

        try {
            $cutoffDate = now()->subDays($days);

            // Cleanup local backups
            $this->cleanupLocalBackups($type, $cutoffDate, $dryRun);

            // Cleanup remote backups if configured
            $this->cleanupRemoteBackups($type, $cutoffDate, $dryRun);

            // Display results
            $this->displayResults();

            // Log cleanup
            Log::info("Backup cleanup completed", [
                'days_threshold' => $days,
                'type' => $type,
                'dry_run' => $dryRun,
                'stats' => $this->stats
            ]);

            return 0;

        } catch (\Exception $e) {
            $this->error("❌ Cleanup failed: " . $e->getMessage());
            Log::error("Backup cleanup failed", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }

    /**
     * Cleanup local backups
     */
    protected function cleanupLocalBackups(string $type, $cutoffDate, bool $dryRun): void
    {
        $this->info("📁 Cleaning up local backups...");

        $backups = Storage::disk('backups')->allFiles();
        $this->stats['scanned'] += count($backups);

        $toDelete = [];

        foreach ($backups as $file) {
            $filePath = Storage::disk('backups')->path($file);

            // Check if file is old enough
            if (filemtime($filePath) >= $cutoffDate->timestamp) {
                continue; // Too new
            }

            // Check type filter
            if (!$this->matchesTypeFilter($file, $type)) {
                continue;
            }

            $toDelete[] = $file;
        }

        if (empty($toDelete)) {
            $this->info("✅ No old backups found to clean up");
            return;
        }

        $this->info("Found " . count($toDelete) . " old backups to clean up");

        foreach ($toDelete as $file) {
            try {
                $filePath = Storage::disk('backups')->path($file);
                $size = filesize($filePath);

                if ($dryRun) {
                    $this->line("  Would delete: {$file} (" . $this->formatBytes($size) . ")");
                } else {
                    Storage::disk('backups')->delete($file);
                    $this->line("  🗑️  Deleted: {$file} (" . $this->formatBytes($size) . ")");
                }

                $this->stats['deleted']++;
                $this->stats['space_freed'] += $size;

            } catch (\Exception $e) {
                $this->stats['errors']++;
                $this->error("  ❌ Failed to delete {$file}: " . $e->getMessage());
            }
        }
    }

    /**
     * Cleanup remote backups
     */
    protected function cleanupRemoteBackups(string $type, $cutoffDate, bool $dryRun): void
    {
        try {
            $this->info("☁️  Cleaning up remote backups...");

            $remoteBackups = Storage::disk('backup_s3')->allFiles();
            $this->stats['scanned'] += count($remoteBackups);

            $toDelete = [];

            foreach ($remoteBackups as $file) {
                $filePath = Storage::disk('backup_s3')->path($file);

                // Check if file is old enough
                if (filemtime($filePath) >= $cutoffDate->timestamp) {
                    continue; // Too new
                }

                // Check type filter
                if (!$this->matchesTypeFilter($file, $type)) {
                    continue;
                }

                $toDelete[] = $file;
            }

            if (empty($toDelete)) {
                $this->info("✅ No old remote backups found to clean up");
                return;
            }

            $this->info("Found " . count($toDelete) . " old remote backups to clean up");

            foreach ($toDelete as $file) {
                try {
                    $size = Storage::disk('backup_s3')->size($file);

                    if ($dryRun) {
                        $this->line("  Would delete remote: {$file} (" . $this->formatBytes($size) . ")");
                    } else {
                        Storage::disk('backup_s3')->delete($file);
                        $this->line("  🗑️  Deleted remote: {$file} (" . $this->formatBytes($size) . ")");
                    }

                    $this->stats['deleted']++;
                    $this->stats['space_freed'] += $size;

                } catch (\Exception $e) {
                    $this->stats['errors']++;
                    $this->error("  ❌ Failed to delete remote {$file}: " . $e->getMessage());
                }
            }

        } catch (\Exception $e) {
            $this->warn("Could not cleanup remote backups: " . $e->getMessage());
        }
    }

    /**
     * Check if file matches type filter
     */
    protected function matchesTypeFilter(string $file, string $type): bool
    {
        switch ($type) {
            case 'database':
                return strpos($file, 'backup_database_') === 0 ||
                       strpos($file, 'database/') === 0 ||
                       preg_match('/backup_.*_database_/', $file);

            case 'files':
                return strpos($file, 'files_backup_') === 0 ||
                       strpos($file, 'files/') === 0 ||
                       (strpos($file, 'backup_') === 0 && !preg_match('/backup_.*_database_/', $file));

            case 'all':
            default:
                return true;
        }
    }

    /**
     * Display cleanup results
     */
    protected function displayResults(): void
    {
        $this->newLine();
        $this->info("📊 Cleanup Results:");
        $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");

        $this->line("Files scanned: {$this->stats['scanned']}");
        $this->line("Files deleted: {$this->stats['deleted']}");
        $this->line("Space freed: " . $this->formatBytes($this->stats['space_freed']));

        if ($this->stats['errors'] > 0) {
            $this->line("Errors encountered: {$this->stats['errors']}");
        }

        $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");

        if ($this->stats['deleted'] > 0) {
            $this->info("✅ Cleanup completed successfully");
        } else {
            $this->info("ℹ️  No files were deleted");
        }
    }

    /**
     * Format bytes to human readable format
     */
    protected function formatBytes(int $bytes): string
    {
        $units = ['B', 'KB', 'MB', 'GB', 'TB'];
        $i = 0;

        while ($bytes >= 1024 && $i < count($units) - 1) {
            $bytes /= 1024;
            $i++;
        }

        return round($bytes, 2) . ' ' . $units[$i];
    }
}