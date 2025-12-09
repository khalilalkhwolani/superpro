<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Collection;

class BackupSystemCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:system
                          {--type=all : Backup type (all, database, files)}
                          {--encrypt : Encrypt all backups}
                          {--compress : Compress file backups}
                          {--verify : Verify backup integrity}
                          {--remote : Upload to remote storage}
                          {--cleanup-days=30 : Days to keep backups}
                          {--dry-run : Show what would be backed up without executing}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Comprehensive system backup with database, files, and remote storage';

    /**
     * Backup results
     */
    protected array $results = [];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $type = $this->option('type');
        $encrypt = $this->option('encrypt');
        $compress = $this->option('compress');
        $verify = $this->option('verify');
        $remote = $this->option('remote');
        $cleanupDays = (int) $this->option('cleanup-days');
        $dryRun = $this->option('dry-run');

        $this->info("🔒 Starting comprehensive system backup...");
        $this->info("Type: {$type}, Encrypt: " . ($encrypt ? 'Yes' : 'No') . ", Remote: " . ($remote ? 'Yes' : 'No'));

        if ($dryRun) {
            $this->warn("🔍 DRY RUN MODE - No actual backups will be created");
        }

        try {
            $startTime = microtime(true);

            // Execute backups based on type
            switch ($type) {
                case 'database':
                    $this->backupDatabase($encrypt, $verify, $dryRun);
                    break;
                case 'files':
                    $this->backupFiles($encrypt, $compress, $verify, $dryRun);
                    break;
                case 'all':
                default:
                    $this->backupDatabase($encrypt, $verify, $dryRun);
                    $this->backupFiles($encrypt, $compress, $verify, $dryRun);
                    break;
            }

            // Upload to remote storage if requested
            if ($remote && !$dryRun) {
                $this->uploadToRemote();
            }

            // Cleanup old backups
            if (!$dryRun) {
                $this->cleanupOldBackups($cleanupDays);
            }

            $duration = round(microtime(true) - $startTime, 2);
            $this->displayResults($duration);

            // Log successful backup
            Log::info("System backup completed successfully", [
                'type' => $type,
                'encrypted' => $encrypt,
                'remote_upload' => $remote,
                'duration_seconds' => $duration,
                'results' => $this->results
            ]);

            return 0;

        } catch (\Exception $e) {
            $this->error("❌ System backup failed: " . $e->getMessage());
            Log::error("System backup failed", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }

    /**
     * Backup database
     */
    protected function backupDatabase(bool $encrypt, bool $verify, bool $dryRun): void
    {
        $this->info("📊 Backing up database...");

        if ($dryRun) {
            $this->line("  Would backup database with encryption: " . ($encrypt ? 'Yes' : 'No'));
            $this->results['database'] = ['status' => 'simulated', 'size' => 'unknown'];
            return;
        }

        $options = ['--encrypt' => $encrypt];
        if ($verify) {
            $options['--verify'] = true;
        }

        $exitCode = Artisan::call('backup:database', $options);

        if ($exitCode === 0) {
            $this->results['database'] = [
                'status' => 'success',
                'output' => Artisan::output()
            ];
            $this->info("✅ Database backup completed");
        } else {
            throw new \Exception("Database backup failed with exit code: {$exitCode}");
        }
    }

    /**
     * Backup files
     */
    protected function backupFiles(bool $encrypt, bool $compress, bool $verify, bool $dryRun): void
    {
        $this->info("📁 Backing up files...");

        if ($dryRun) {
            $this->line("  Would backup files with encryption: " . ($encrypt ? 'Yes' : 'No') . ", compression: " . ($compress ? 'Yes' : 'No'));
            $this->results['files'] = ['status' => 'simulated', 'size' => 'unknown'];
            return;
        }

        $options = [
            '--encrypt' => $encrypt,
            '--include-storage' => true,
            '--include-config' => true
        ];

        if ($compress) {
            $options['--compress'] = true;
        }
        if ($verify) {
            $options['--verify'] = true;
        }

        $exitCode = Artisan::call('backup:files', $options);

        if ($exitCode === 0) {
            $this->results['files'] = [
                'status' => 'success',
                'output' => Artisan::output()
            ];
            $this->info("✅ Files backup completed");
        } else {
            throw new \Exception("Files backup failed with exit code: {$exitCode}");
        }
    }

    /**
     * Upload backups to remote storage
     */
    protected function uploadToRemote(): void
    {
        $this->info("☁️  Uploading backups to remote storage...");

        $localBackups = Storage::disk('backups')->allFiles();
        $uploadedCount = 0;

        foreach ($localBackups as $file) {
            // Skip if already uploaded (check by timestamp or hash)
            if ($this->isAlreadyUploaded($file)) {
                continue;
            }

            try {
                $content = Storage::disk('backups')->get($file);
                Storage::disk('backup_s3')->put($file, $content);
                $uploadedCount++;
                $this->line("  ✓ Uploaded: {$file}");
            } catch (\Exception $e) {
                $this->warn("  ⚠️  Failed to upload {$file}: " . $e->getMessage());
            }
        }

        $this->results['remote_upload'] = [
            'status' => 'completed',
            'files_uploaded' => $uploadedCount
        ];

        $this->info("✅ Remote upload completed ({$uploadedCount} files)");
    }

    /**
     * Check if file is already uploaded
     */
    protected function isAlreadyUploaded(string $file): bool
    {
        // Simple check - in production you might want to use checksums or timestamps
        return Storage::disk('backup_s3')->exists($file);
    }

    /**
     * Cleanup old backups
     */
    protected function cleanupOldBackups(int $days): void
    {
        $this->info("🗑️  Cleaning up backups older than {$days} days...");

        $cutoffDate = now()->subDays($days);
        $deletedCount = 0;

        // Cleanup local backups
        $localFiles = Storage::disk('backups')->allFiles();
        foreach ($localFiles as $file) {
            $filePath = Storage::disk('backups')->path($file);
            if (filemtime($filePath) < $cutoffDate->timestamp) {
                Storage::disk('backups')->delete($file);
                $deletedCount++;
            }
        }

        // Cleanup remote backups if configured
        try {
            $remoteFiles = Storage::disk('backup_s3')->allFiles();
            foreach ($remoteFiles as $file) {
                $filePath = Storage::disk('backup_s3')->path($file);
                if (filemtime($filePath) < $cutoffDate->timestamp) {
                    Storage::disk('backup_s3')->delete($file);
                    $deletedCount++;
                }
            }
        } catch (\Exception $e) {
            $this->warn("Could not cleanup remote backups: " . $e->getMessage());
        }

        $this->results['cleanup'] = [
            'status' => 'completed',
            'files_deleted' => $deletedCount
        ];

        $this->info("✅ Cleanup completed ({$deletedCount} files removed)");
    }

    /**
     * Display backup results
     */
    protected function displayResults(float $duration): void
    {
        $this->newLine();
        $this->info("📊 Backup Summary:");
        $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");

        foreach ($this->results as $type => $result) {
            $status = $result['status'] ?? 'unknown';
            $statusIcon = match($status) {
                'success', 'completed' => '✅',
                'simulated' => '🔍',
                'failed' => '❌',
                default => '⚠️'
            };

            $this->line("{$statusIcon} {$type}: {$status}");

            if (isset($result['files_uploaded'])) {
                $this->line("    Files uploaded: {$result['files_uploaded']}");
            }
            if (isset($result['files_deleted'])) {
                $this->line("    Files deleted: {$result['files_deleted']}");
            }
        }

        $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
        $this->line("⏱️  Total duration: {$duration}s");
        $this->line("📅 Completed at: " . now()->format('Y-m-d H:i:s'));

        // Security reminder
        $this->newLine();
        $this->warn("🔐 Security Reminder:");
        $this->line("  • Store encryption keys securely");
        $this->line("  • Test recovery procedures regularly");
        $this->line("  • Monitor backup storage capacity");
        $this->line("  • Verify backup integrity periodically");
    }
}