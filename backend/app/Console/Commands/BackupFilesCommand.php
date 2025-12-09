<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;
use ZipArchive;

class BackupFilesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:files
                          {--encrypt : Encrypt the backup archive}
                          {--path= : Custom backup path (relative to storage/backups)}
                          {--include-env : Include .env file in backup}
                          {--include-storage : Include storage directory}
                          {--include-config : Include config files}
                          {--exclude-patterns= : Comma-separated patterns to exclude}
                          {--verify : Verify backup integrity after creation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create encrypted file system backup with selective inclusion';

    /**
     * Default directories and files to backup
     */
    protected array $defaultPaths = [
        'storage/app',
        'storage/logs',
        'storage/framework/cache',
        'storage/framework/sessions',
        'storage/framework/views',
        'bootstrap/cache',
        'public/uploads',
        'public/storage'
    ];

    /**
     * Sensitive files that should be encrypted separately
     */
    protected array $sensitiveFiles = [
        '.env',
        '.env.example',
        '.env.testing'
    ];

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $encrypt = $this->option('encrypt');
        $customPath = $this->option('path');
        $includeEnv = $this->option('include-env');
        $includeStorage = $this->option('include-storage');
        $includeConfig = $this->option('include-config');
        $excludePatterns = $this->option('exclude-patterns') ? explode(',', $this->option('exclude-patterns')) : [];
        $verify = $this->option('verify');

        $this->info("📁 Starting file system backup process...");

        try {
            // Determine what to backup
            $pathsToBackup = $this->determineBackupPaths($includeStorage, $includeConfig);

            // Generate backup filename
            $timestamp = now()->format('Y-m-d_H-i-s');
            $filename = "files_backup_{$timestamp}.zip";
            $backupPath = $customPath ? "backups/{$customPath}/{$filename}" : "backups/files/{$filename}";

            // Create temporary directory for staging
            $tempDir = $this->createTempDirectory();
            $archivePath = $tempDir . '/' . $filename;

            // Create zip archive
            $zip = new ZipArchive();
            if ($zip->open($archivePath, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
                throw new \Exception("Failed to create zip archive");
            }

            $this->line("📦 Creating backup archive...");

            // Add files to archive
            $totalFiles = 0;
            foreach ($pathsToBackup as $path) {
                if (file_exists(base_path($path))) {
                    $filesAdded = $this->addPathToZip($zip, base_path($path), $path, $excludePatterns);
                    $totalFiles += $filesAdded;
                    $this->line("  ✓ Added {$filesAdded} files from {$path}");
                } else {
                    $this->warn("  ⚠️  Path not found: {$path}");
                }
            }

            // Handle sensitive files
            if ($includeEnv) {
                $sensitiveFilesAdded = $this->addSensitiveFiles($zip, $tempDir);
                $totalFiles += $sensitiveFilesAdded;
                $this->line("  ✓ Added {$sensitiveFilesAdded} sensitive files");
            }

            $zip->close();

            // Encrypt if requested
            if ($encrypt) {
                $this->line("🔐 Encrypting backup...");
                $encryptedContent = Crypt::encrypt(file_get_contents($archivePath));
                Storage::put($backupPath . '.enc', $encryptedContent);
                $backupPath .= '.enc';
                unlink($archivePath);
            } else {
                Storage::put($backupPath, file_get_contents($archivePath));
                unlink($archivePath);
            }

            // Clean up temp directory
            $this->removeDirectory($tempDir);

            // Verify backup if requested
            if ($verify) {
                $this->line("✅ Verifying backup integrity...");
                if (!$this->verifyBackup($backupPath, $encrypt)) {
                    throw new \Exception("Backup verification failed");
                }
            }

            // Log successful backup
            Log::info("File system backup completed successfully", [
                'paths_backed_up' => $pathsToBackup,
                'total_files' => $totalFiles,
                'path' => $backupPath,
                'encrypted' => $encrypt,
                'size' => Storage::size($backupPath)
            ]);

            $this->info("✅ File system backup completed successfully!");
            $this->line("📁 Backup saved to: storage/app/{$backupPath}");
            $this->line("📊 Total files: {$totalFiles}");
            $this->line("📏 Size: " . $this->formatBytes(Storage::size($backupPath)));

            // Clean up old backups (keep last 20)
            $this->cleanupOldBackups();

            return 0;

        } catch (\Exception $e) {
            $this->error("❌ File backup failed: " . $e->getMessage());
            Log::error("File system backup failed", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }

    /**
     * Determine which paths to backup based on options
     */
    protected function determineBackupPaths(bool $includeStorage, bool $includeConfig): array
    {
        $paths = [];

        if ($includeStorage) {
            $paths = array_merge($paths, $this->defaultPaths);
        }

        if ($includeConfig) {
            $paths[] = 'config';
        }

        // Always include some essential files
        $paths[] = 'artisan';
        $paths[] = 'composer.json';
        $paths[] = 'composer.lock';

        return array_unique($paths);
    }

    /**
     * Add a path to zip archive recursively
     */
    protected function addPathToZip(ZipArchive $zip, string $sourcePath, string $relativePath, array $excludePatterns): int
    {
        $filesAdded = 0;

        if (is_file($sourcePath)) {
            // Check exclusion patterns
            foreach ($excludePatterns as $pattern) {
                if (fnmatch($pattern, $relativePath)) {
                    return 0;
                }
            }

            $zip->addFile($sourcePath, $relativePath);
            return 1;
        }

        if (!is_dir($sourcePath)) {
            return 0;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($sourcePath, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::LEAVES_ONLY
        );

        foreach ($iterator as $file) {
            if (!$file->isFile()) {
                continue;
            }

            $filePath = $file->getRealPath();
            $relativeFilePath = $relativePath . '/' . substr($filePath, strlen($sourcePath) + 1);

            // Check exclusion patterns
            $excluded = false;
            foreach ($excludePatterns as $pattern) {
                if (fnmatch($pattern, $relativeFilePath)) {
                    $excluded = true;
                    break;
                }
            }

            if (!$excluded) {
                $zip->addFile($filePath, $relativeFilePath);
                $filesAdded++;
            }
        }

        return $filesAdded;
    }

    /**
     * Add sensitive files with special handling
     */
    protected function addSensitiveFiles(ZipArchive $zip, string $tempDir): int
    {
        $filesAdded = 0;

        foreach ($this->sensitiveFiles as $file) {
            $filePath = base_path($file);
            if (file_exists($filePath)) {
                // Add to zip with encrypted content
                $content = file_get_contents($filePath);
                $encryptedContent = Crypt::encrypt($content);

                $tempEncryptedFile = $tempDir . '/encrypted_' . basename($file) . '.enc';
                file_put_contents($tempEncryptedFile, $encryptedContent);

                $zip->addFile($tempEncryptedFile, 'sensitive/' . basename($file) . '.enc');
                $filesAdded++;

                unlink($tempEncryptedFile);
            }
        }

        return $filesAdded;
    }

    /**
     * Verify backup integrity
     */
    protected function verifyBackup(string $path, bool $encrypted): bool
    {
        try {
            if ($encrypted) {
                $content = Crypt::decrypt(Storage::get($path));
                $tempFile = tempnam(sys_get_temp_dir(), 'backup_verify_');
                file_put_contents($tempFile, $content);
                $isValid = $this->isValidZip($tempFile);
                unlink($tempFile);
                return $isValid;
            } else {
                $tempFile = tempnam(sys_get_temp_dir(), 'backup_verify_');
                file_put_contents($tempFile, Storage::get($path));
                $isValid = $this->isValidZip($tempFile);
                unlink($tempFile);
                return $isValid;
            }
        } catch (\Exception $e) {
            $this->error("Backup verification failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if file is a valid zip archive
     */
    protected function isValidZip(string $filePath): bool
    {
        $zip = new ZipArchive();
        $result = $zip->open($filePath);
        if ($result === true) {
            $zip->close();
            return true;
        }
        return false;
    }

    /**
     * Create temporary directory
     */
    protected function createTempDirectory(): string
    {
        $tempDir = sys_get_temp_dir() . '/laravel_backup_' . uniqid();
        mkdir($tempDir, 0755, true);
        return $tempDir;
    }

    /**
     * Remove directory recursively
     */
    protected function removeDirectory(string $dir): void
    {
        if (!is_dir($dir)) {
            return;
        }

        $iterator = new \RecursiveIteratorIterator(
            new \RecursiveDirectoryIterator($dir, \RecursiveDirectoryIterator::SKIP_DOTS),
            \RecursiveIteratorIterator::CHILD_FIRST
        );

        foreach ($iterator as $file) {
            if ($file->isDir()) {
                rmdir($file->getRealPath());
            } else {
                unlink($file->getRealPath());
            }
        }

        rmdir($dir);
    }

    /**
     * Clean up old backups (keep last 20)
     */
    protected function cleanupOldBackups(): void
    {
        $backups = Storage::files('backups/files');

        if (count($backups) <= 20) {
            return;
        }

        // Sort by modified time, keep newest 20
        usort($backups, function ($a, $b) {
            return Storage::lastModified($b) <=> Storage::lastModified($a);
        });

        $toDelete = array_slice($backups, 20);
        foreach ($toDelete as $file) {
            Storage::delete($file);
            $this->line("🗑️  Cleaned up old backup: {$file}");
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