<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class BackupDatabaseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'backup:database
                          {--encrypt : Encrypt the backup file}
                          {--path= : Custom backup path (relative to storage/backups)}
                          {--compress : Compress the backup}
                          {--verify : Verify backup integrity after creation}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create encrypted database backup with integrity verification';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $encrypt = $this->option('encrypt');
        $customPath = $this->option('path');
        $compress = $this->option('compress');
        $verify = $this->option('verify');

        $this->info("🔒 Starting database backup process...");

        try {
            $connection = config('database.default');
            $config = config("database.connections.{$connection}");

            $driver = $config['driver'];
            $database = $config['database'];

            $this->line("📊 Database: {$database} ({$driver})");

            // Generate backup filename
            $timestamp = now()->format('Y-m-d_H-i-s');
            $filename = "backup_{$database}_{$timestamp}";

            if ($compress) {
                $filename .= '.sql.gz';
            } else {
                $filename .= '.sql';
            }

            $backupPath = $customPath ? "backups/{$customPath}/{$filename}" : "backups/database/{$filename}";

            // Create backup based on driver
            $tempFile = $this->createDatabaseDump($driver, $config, $compress);

            if (!$tempFile) {
                throw new \Exception("Failed to create database dump");
            }

            // Encrypt if requested
            if ($encrypt) {
                $this->line("🔐 Encrypting backup...");
                $encryptedContent = Crypt::encrypt(file_get_contents($tempFile));
                Storage::put($backupPath . '.enc', $encryptedContent);
                $backupPath .= '.enc';
                unlink($tempFile); // Remove temp file
            } else {
                Storage::put($backupPath, file_get_contents($tempFile));
                unlink($tempFile);
            }

            // Verify backup if requested
            if ($verify) {
                $this->line("✅ Verifying backup integrity...");
                if (!$this->verifyBackup($backupPath, $encrypt)) {
                    throw new \Exception("Backup verification failed");
                }
            }

            // Log successful backup
            Log::info("Database backup completed successfully", [
                'database' => $database,
                'driver' => $driver,
                'path' => $backupPath,
                'encrypted' => $encrypt,
                'compressed' => $compress,
                'size' => Storage::size($backupPath)
            ]);

            $this->info("✅ Database backup completed successfully!");
            $this->line("📁 Backup saved to: storage/app/{$backupPath}");
            $this->line("📏 Size: " . $this->formatBytes(Storage::size($backupPath)));

            // Clean up old backups (keep last 30)
            $this->cleanupOldBackups();

            return 0;

        } catch (\Exception $e) {
            $this->error("❌ Backup failed: " . $e->getMessage());
            Log::error("Database backup failed", [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }
    }

    /**
     * Create database dump based on driver
     */
    protected function createDatabaseDump(string $driver, array $config, bool $compress): ?string
    {
        $tempFile = tempnam(sys_get_temp_dir(), 'db_backup_');

        switch ($driver) {
            case 'mysql':
            case 'mariadb':
                return $this->createMySQLDump($config, $tempFile, $compress);

            case 'pgsql':
                return $this->createPostgreSQLDump($config, $tempFile, $compress);

            case 'sqlite':
                return $this->createSQLiteDump($config, $tempFile, $compress);

            case 'sqlsrv':
                return $this->createSQLServerDump($config, $tempFile, $compress);

            default:
                throw new \Exception("Unsupported database driver: {$driver}");
        }
    }

    /**
     * Create MySQL/MariaDB dump
     */
    protected function createMySQLDump(array $config, string $tempFile, bool $compress): ?string
    {
        $host = $config['host'];
        $port = $config['port'] ?? 3306;
        $database = $config['database'];
        $username = $config['username'];
        $password = $config['password'];

        $command = [
            'mysqldump',
            '--host=' . $host,
            '--port=' . $port,
            '--user=' . $username,
            '--password=' . $password,
            '--single-transaction',
            '--routines',
            '--triggers',
            $database
        ];

        if ($compress) {
            $command[] = '|';
            $command[] = 'gzip';
            $command[] = '-c';
            $tempFile .= '.gz';
        }

        $process = new Process($command);
        $process->setTimeout(3600); // 1 hour timeout

        try {
            $process->mustRun();
            file_put_contents($tempFile, $process->getOutput());
            return $tempFile;
        } catch (ProcessFailedException $e) {
            throw new \Exception("MySQL dump failed: " . $e->getMessage());
        }
    }

    /**
     * Create PostgreSQL dump
     */
    protected function createPostgreSQLDump(array $config, string $tempFile, bool $compress): ?string
    {
        $host = $config['host'];
        $port = $config['port'] ?? 5432;
        $database = $config['database'];
        $username = $config['username'];
        $password = $config['password'];

        $command = [
            'pg_dump',
            '--host=' . $host,
            '--port=' . $port,
            '--username=' . $username,
            '--no-password',
            '--format=custom',
            '--compress=9',
            '--file=' . $tempFile,
            $database
        ];

        // Set PGPASSWORD environment variable
        $env = ['PGPASSWORD' => $password];

        $process = new Process($command, null, $env);
        $process->setTimeout(3600);

        try {
            $process->mustRun();
            return $tempFile;
        } catch (ProcessFailedException $e) {
            throw new \Exception("PostgreSQL dump failed: " . $e->getMessage());
        }
    }

    /**
     * Create SQLite dump
     */
    protected function createSQLiteDump(array $config, string $tempFile, bool $compress): ?string
    {
        $database = database_path($config['database']);

        if (!file_exists($database)) {
            throw new \Exception("SQLite database file not found: {$database}");
        }

        $command = ['sqlite3', $database, '.dump'];

        $process = new Process($command);
        $process->setTimeout(1800);

        try {
            $process->mustRun();
            file_put_contents($tempFile, $process->getOutput());

            if ($compress) {
                $compressedFile = $tempFile . '.gz';
                $gzipProcess = new Process(['gzip', $tempFile]);
                $gzipProcess->mustRun();
                rename($tempFile . '.gz', $compressedFile);
                return $compressedFile;
            }

            return $tempFile;
        } catch (ProcessFailedException $e) {
            throw new \Exception("SQLite dump failed: " . $e->getMessage());
        }
    }

    /**
     * Create SQL Server dump
     */
    protected function createSQLServerDump(array $config, string $tempFile, bool $compress): ?string
    {
        // SQL Server backup using sqlcmd or bcp
        // This is a simplified implementation
        $host = $config['host'];
        $port = $config['port'] ?? 1433;
        $database = $config['database'];
        $username = $config['username'];
        $password = $config['password'];

        $command = [
            'sqlcmd',
            '-S', "{$host},{$port}",
            '-U', $username,
            '-P', $password,
            '-Q', "BACKUP DATABASE [{$database}] TO DISK = N'{$tempFile}' WITH FORMAT, COMPRESSION"
        ];

        $process = new Process($command);
        $process->setTimeout(3600);

        try {
            $process->mustRun();
            return $tempFile;
        } catch (ProcessFailedException $e) {
            throw new \Exception("SQL Server dump failed: " . $e->getMessage());
        }
    }

    /**
     * Verify backup integrity
     */
    protected function verifyBackup(string $path, bool $encrypted): bool
    {
        try {
            if ($encrypted) {
                $content = Crypt::decrypt(Storage::get($path));
            } else {
                $content = Storage::get($path);
            }

            // Basic verification - check if content is not empty and contains SQL
            if (empty($content)) {
                return false;
            }

            // For SQL backups, check for basic SQL structure
            if (strpos($content, 'CREATE') === false && strpos($content, 'INSERT') === false) {
                return false;
            }

            return true;
        } catch (\Exception $e) {
            $this->error("Backup verification failed: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Clean up old backups (keep last 30)
     */
    protected function cleanupOldBackups(): void
    {
        $backups = Storage::files('backups/database');

        if (count($backups) <= 30) {
            return;
        }

        // Sort by modified time, keep newest 30
        usort($backups, function ($a, $b) {
            return Storage::lastModified($b) <=> Storage::lastModified($a);
        });

        $toDelete = array_slice($backups, 30);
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