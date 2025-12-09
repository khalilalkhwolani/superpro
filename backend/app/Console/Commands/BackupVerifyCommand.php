<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Log;
use ZipArchive;

class BackupVerifyCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:verify
                          {--path= : Specific backup path to verify}
                          {--all : Verify all backups}
                          {--type=database : Backup type to verify (database, files, all)}
                          {--days=7 : Check backups from last N days}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Verify integrity and completeness of backup files';

    /**
     * Verification results
     */
    protected array $results = [
        'total' => 0,
        'verified' => 0,
        'failed' => 0,
        'corrupted' => 0,
        'missing' => 0
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $path = $this->option('path');
        $all = $this->option('all');
        $type = $this->option('type');
        $days = (int) $this->option('days');

        $this->info("🔍 Starting backup verification...");

        try {
            if ($path) {
                // Verify specific backup
                $this->verifySpecificBackup($path);
            } elseif ($all) {
                // Verify all backups
                $this->verifyAllBackups($days);
            } else {
                // Verify recent backups by type
                $this->verifyBackupsByType($type, $days);
            }

            // Display results
            $this->displayResults();

            // Log results
            Log::info("Backup verification completed", [
                'results' => $this->results,
                'type' => $type,
                'days' => $days
            ]);

            // Return appropriate exit code
            if ($this->results['failed'] > 0 || $this->results['corrupted'] > 0 || $this->results['missing'] > 0) {
                $this->warn("⚠️  Some backups failed verification");
                return 1;
            }

            $this->info("✅ All backups verified successfully");
            return 0;

        } catch (\Exception $e) {
            $this->error("❌ Verification failed: " . $e->getMessage());
            Log::error("Backup verification failed", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }

    /**
     * Verify a specific backup file
     */
    protected function verifySpecificBackup(string $path): void
    {
        $this->results['total'] = 1;

        if (!Storage::disk('backups')->exists($path)) {
            $this->results['missing']++;
            $this->error("❌ Backup file not found: {$path}");
            return;
        }

        $this->line("Verifying: {$path}");

        try {
            $isValid = $this->verifyBackupFile($path);
            if ($isValid) {
                $this->results['verified']++;
                $this->info("✅ Backup verified successfully");
            } else {
                $this->results['corrupted']++;
                $this->error("❌ Backup is corrupted");
            }
        } catch (\Exception $e) {
            $this->results['failed']++;
            $this->error("❌ Verification failed: " . $e->getMessage());
        }
    }

    /**
     * Verify all backups from the last N days
     */
    protected function verifyAllBackups(int $days): void
    {
        $cutoffDate = now()->subDays($days);
        $backups = Storage::disk('backups')->allFiles();

        $recentBackups = array_filter($backups, function ($file) use ($cutoffDate) {
            $filePath = Storage::disk('backups')->path($file);
            return filemtime($filePath) >= $cutoffDate->timestamp;
        });

        $this->results['total'] = count($recentBackups);

        $this->info("Found {$this->results['total']} backups to verify");

        foreach ($recentBackups as $backup) {
            $this->line("Verifying: {$backup}");

            try {
                $isValid = $this->verifyBackupFile($backup);
                if ($isValid) {
                    $this->results['verified']++;
                    $this->line("  ✅ Verified");
                } else {
                    $this->results['corrupted']++;
                    $this->line("  ❌ Corrupted");
                }
            } catch (\Exception $e) {
                $this->results['failed']++;
                $this->line("  ❌ Failed: " . $e->getMessage());
            }
        }
    }

    /**
     * Verify backups by type
     */
    protected function verifyBackupsByType(string $type, int $days): void
    {
        $cutoffDate = now()->subDays($days);
        $backups = Storage::disk('backups')->allFiles();

        $filteredBackups = array_filter($backups, function ($file) use ($type, $cutoffDate) {
            $filePath = Storage::disk('backups')->path($file);

            // Check date
            if (filemtime($filePath) < $cutoffDate->timestamp) {
                return false;
            }

            // Check type
            switch ($type) {
                case 'database':
                    return strpos($file, 'backup_database_') === 0 || strpos($file, 'database/') === 0;
                case 'files':
                    return strpos($file, 'files_backup_') === 0 || strpos($file, 'files/') === 0;
                case 'all':
                default:
                    return true;
            }
        });

        $this->results['total'] = count($filteredBackups);

        $this->info("Found {$this->results['total']} {$type} backups to verify");

        foreach ($filteredBackups as $backup) {
            $this->line("Verifying: {$backup}");

            try {
                $isValid = $this->verifyBackupFile($backup);
                if ($isValid) {
                    $this->results['verified']++;
                    $this->line("  ✅ Verified");
                } else {
                    $this->results['corrupted']++;
                    $this->line("  ❌ Corrupted");
                }
            } catch (\Exception $e) {
                $this->results['failed']++;
                $this->line("  ❌ Failed: " . $e->getMessage());
            }
        }
    }

    /**
     * Verify a single backup file
     */
    protected function verifyBackupFile(string $path): bool
    {
        $content = Storage::disk('backups')->get($path);

        // Check if encrypted
        $isEncrypted = !preg_match('/^-- MySQL dump|^-- PostgreSQL|^SQLite format|^PK\x03\x04/', $content);

        if ($isEncrypted) {
            try {
                $content = Crypt::decrypt($content);
            } catch (\Exception $e) {
                return false; // Decryption failed
            }
        }

        // Determine file type and verify accordingly
        if (preg_match('/^-- MySQL dump/', $content)) {
            return $this->verifyMySQLDump($content);
        } elseif (preg_match('/^-- PostgreSQL/', $content)) {
            return $this->verifyPostgreSQLDump($content);
        } elseif (strpos($content, 'SQLite format') === 0) {
            return $this->verifySQLiteDump($content);
        } elseif (strpos($content, "PK\x03\x04") === 0) {
            return $this->verifyZipArchive($content);
        }

        // Unknown format - basic check
        return !empty($content) && strlen($content) > 100;
    }

    /**
     * Verify MySQL dump
     */
    protected function verifyMySQLDump(string $content): bool
    {
        // Check for basic MySQL dump structure
        return strpos($content, 'CREATE TABLE') !== false ||
               strpos($content, 'INSERT INTO') !== false ||
               strpos($content, 'LOCK TABLES') !== false;
    }

    /**
     * Verify PostgreSQL dump
     */
    protected function verifyPostgreSQLDump(string $content): bool
    {
        // Check for basic PostgreSQL dump structure
        return strpos($content, 'CREATE TABLE') !== false ||
               strpos($content, 'COPY ') !== false ||
               strpos($content, 'CREATE SEQUENCE') !== false;
    }

    /**
     * Verify SQLite dump
     */
    protected function verifySQLiteDump(string $content): bool
    {
        // Check for basic SQLite dump structure
        return strpos($content, 'CREATE TABLE') !== false ||
               strpos($content, 'INSERT INTO') !== false ||
               strpos($content, 'PRAGMA') !== false;
    }

    /**
     * Verify ZIP archive
     */
    protected function verifyZipArchive(string $content): bool
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'verify_zip_');
        file_put_contents($tempFile, $content);

        $zip = new ZipArchive();
        $result = $zip->open($tempFile);

        if ($result === true) {
            $zip->close();
            unlink($tempFile);
            return true;
        }

        unlink($tempFile);
        return false;
    }

    /**
     * Display verification results
     */
    protected function displayResults(): void
    {
        $this->newLine();
        $this->info("📊 Verification Results:");
        $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");

        $this->line("Total backups checked: {$this->results['total']}");
        $this->line("✅ Successfully verified: {$this->results['verified']}");
        $this->line("❌ Failed verification: {$this->results['failed']}");
        $this->line("🔧 Corrupted backups: {$this->results['corrupted']}");
        $this->line("📁 Missing backups: {$this->results['missing']}");

        $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");

        $successRate = $this->results['total'] > 0 ?
            round(($this->results['verified'] / $this->results['total']) * 100, 2) : 0;

        $this->line("Success rate: {$successRate}%");

        if ($this->results['failed'] > 0 || $this->results['corrupted'] > 0) {
            $this->warn("⚠️  Issues found with backup integrity!");
            $this->line("Consider running backups again or investigating storage issues.");
        }
    }
}