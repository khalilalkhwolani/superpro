<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use ZipArchive;

class RestoreFilesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'restore:files
                          {backup_file : Path to backup file (relative to storage/backups)}
                          {--confirm : Confirm restoration (required for safety)}
                          {--create-backup : Create backup before restoration}
                          {--overwrite : Overwrite existing files}
                          {--target-path= : Target path for restoration (default: base_path())}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restore files from encrypted backup archive with safety checks';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $backupFile = $this->argument('backup_file');
        $confirmed = $this->option('confirm');
        $createBackup = $this->option('create-backup');
        $overwrite = $this->option('overwrite');
        $targetPath = $this->option('target-path') ?: base_path();

        $this->warn("⚠️  FILE SYSTEM RESTORATION OPERATION");
        $this->warn("This will restore files to: {$targetPath}");
        $this->line("Backup file: {$backupFile}");

        if (!$confirmed) {
            $this->error("❌ Restoration not confirmed. Use --confirm flag to proceed.");
            return 1;
        }

        // Double confirmation
        if (!$this->confirm('Are you absolutely sure you want to restore files? This may overwrite existing files.')) {
            $this->info("Restoration cancelled.");
            return 0;
        }

        try {
            $this->info("🔄 Starting file restoration...");

            // Validate backup file exists
            if (!Storage::disk('backups')->exists($backupFile)) {
                throw new \Exception("Backup file not found: {$backupFile}");
            }

            // Create backup of current files if requested
            if ($createBackup) {
                $this->info("📦 Creating backup of current files...");
                $timestamp = now()->format('Y-m-d_H-i-s');
                $currentBackupName = "pre_restore_backup_{$timestamp}.zip";
                $this->createCurrentFilesBackup($currentBackupName);
                $this->info("✅ Current files backed up to: {$currentBackupName}");
            }

            // Get backup content
            $backupContent = Storage::disk('backups')->get($backupFile);
            $isEncrypted = $this->isEncrypted($backupContent);

            if ($isEncrypted) {
                $this->line("🔐 Decrypting backup...");
                $backupContent = Crypt::decrypt($backupContent);
            }

            // Extract files
            $this->extractFiles($backupContent, $targetPath, $overwrite);

            $this->info("✅ File restoration completed successfully!");

            Log::info("File restoration completed", [
                'backup_file' => $backupFile,
                'target_path' => $targetPath,
                'encrypted' => $isEncrypted,
                'overwrite' => $overwrite
            ]);

            return 0;

        } catch (\Exception $e) {
            $this->error("❌ File restoration failed: " . $e->getMessage());
            Log::error("File restoration failed", [
                'error' => $e->getMessage(),
                'backup_file' => $backupFile,
                'target_path' => $targetPath,
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }

    /**
     * Check if content is encrypted
     */
    protected function isEncrypted(string $content): bool
    {
        // Check if content starts with ZIP magic bytes or is encrypted
        $zipMagic = "\x50\x4B\x03\x04";
        return strpos($content, $zipMagic) !== 0;
    }

    /**
     * Create backup of current files
     */
    protected function createCurrentFilesBackup(string $backupName): void
    {
        $pathsToBackup = [
            'storage/app',
            'storage/logs',
            'storage/framework/cache',
            'storage/framework/sessions',
            'storage/framework/views',
            'bootstrap/cache',
            'config',
            'artisan',
            'composer.json',
            'composer.lock'
        ];

        $zip = new ZipArchive();
        $tempZip = tempnam(sys_get_temp_dir(), 'current_backup_') . '.zip';

        if ($zip->open($tempZip, ZipArchive::CREATE | ZipArchive::OVERWRITE) !== true) {
            throw new \Exception("Failed to create backup archive");
        }

        foreach ($pathsToBackup as $path) {
            $fullPath = base_path($path);
            if (file_exists($fullPath)) {
                $this->addPathToZip($zip, $fullPath, $path);
            }
        }

        $zip->close();

        // Store the backup
        Storage::disk('backups')->put($backupName, file_get_contents($tempZip));
        unlink($tempZip);
    }

    /**
     * Add path to zip archive
     */
    protected function addPathToZip(ZipArchive $zip, string $sourcePath, string $relativePath): void
    {
        if (is_file($sourcePath)) {
            $zip->addFile($sourcePath, $relativePath);
            return;
        }

        if (!is_dir($sourcePath)) {
            return;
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
            $zip->addFile($filePath, $relativeFilePath);
        }
    }

    /**
     * Extract files from backup
     */
    protected function extractFiles(string $backupContent, string $targetPath, bool $overwrite): void
    {
        // Save content to temporary zip file
        $tempZip = tempnam(sys_get_temp_dir(), 'restore_') . '.zip';
        file_put_contents($tempZip, $backupContent);

        $zip = new ZipArchive();
        if ($zip->open($tempZip) !== true) {
            unlink($tempZip);
            throw new \Exception("Failed to open backup archive");
        }

        $this->info("📦 Extracting files...");

        $extractedCount = 0;
        $skippedCount = 0;

        for ($i = 0; $i < $zip->numFiles; $i++) {
            $fileName = $zip->getNameIndex($i);
            $fullTargetPath = $targetPath . '/' . $fileName;

            // Create directory if it doesn't exist
            $dir = dirname($fullTargetPath);
            if (!is_dir($dir)) {
                mkdir($dir, 0755, true);
            }

            // Check if file exists and overwrite is not allowed
            if (file_exists($fullTargetPath) && !$overwrite) {
                $this->warn("⚠️  Skipping existing file: {$fileName}");
                $skippedCount++;
                continue;
            }

            // Extract file
            $zip->extractTo($targetPath, $fileName);
            $extractedCount++;
        }

        $zip->close();
        unlink($tempZip);

        $this->line("✅ Extracted: {$extractedCount} files");
        if ($skippedCount > 0) {
            $this->line("⚠️  Skipped: {$skippedCount} files (use --overwrite to replace)");
        }
    }
}