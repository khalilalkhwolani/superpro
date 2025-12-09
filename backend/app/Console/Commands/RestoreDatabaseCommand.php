<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Artisan;
use Symfony\Component\Process\Process;
use Symfony\Component\Process\Exception\ProcessFailedException;

class RestoreDatabaseCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'restore:database
                          {backup_file : Path to backup file (relative to storage/backups)}
                          {--confirm : Confirm restoration (required for safety)}
                          {--create-backup : Create backup before restoration}
                          {--drop-tables : Drop all tables before restore}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Restore database from encrypted backup with safety checks';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $backupFile = $this->argument('backup_file');
        $confirmed = $this->option('confirm');
        $createBackup = $this->option('create-backup');
        $dropTables = $this->option('drop-tables');

        $this->warn("⚠️  DATABASE RESTORATION OPERATION");
        $this->warn("This will overwrite your current database!");
        $this->line("Backup file: {$backupFile}");

        if (!$confirmed) {
            $this->error("❌ Restoration not confirmed. Use --confirm flag to proceed.");
            return 1;
        }

        // Double confirmation
        if (!$this->confirm('Are you absolutely sure you want to restore the database? This action cannot be undone.')) {
            $this->info("Restoration cancelled.");
            return 0;
        }

        try {
            $this->info("🔄 Starting database restoration...");

            // Validate backup file exists
            if (!Storage::disk('backups')->exists($backupFile)) {
                throw new \Exception("Backup file not found: {$backupFile}");
            }

            // Create backup of current state if requested
            if ($createBackup) {
                $this->info("📦 Creating backup of current database...");
                Artisan::call('backup:database', ['--encrypt' => true]);
                $this->info("✅ Current database backed up");
            }

            // Get database configuration
            $connection = config('database.default');
            $config = config("database.connections.{$connection}");
            $database = $config['database'];

            $this->line("📊 Target database: {$database} ({$config['driver']})");

            // Detect if backup is encrypted
            $backupContent = Storage::disk('backups')->get($backupFile);
            $isEncrypted = $this->isEncrypted($backupContent);

            if ($isEncrypted) {
                $this->line("🔐 Decrypting backup...");
                $backupContent = Crypt::decrypt($backupContent);
            }

            // Save decrypted content to temp file
            $tempFile = $this->createTempFile($backupContent, $backupFile);

            // Perform restoration based on driver
            $this->performRestoration($config, $tempFile, $dropTables);

            // Cleanup
            unlink($tempFile);

            // Verify restoration
            $this->verifyRestoration();

            $this->info("✅ Database restoration completed successfully!");
            $this->warn("🔄 Please restart your application to ensure all connections are refreshed.");

            Log::info("Database restoration completed", [
                'backup_file' => $backupFile,
                'database' => $database,
                'encrypted' => $isEncrypted
            ]);

            return 0;

        } catch (\Exception $e) {
            $this->error("❌ Restoration failed: " . $e->getMessage());
            Log::error("Database restoration failed", [
                'error' => $e->getMessage(),
                'backup_file' => $backupFile,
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
        // Laravel's Crypt::encrypt adds a MAC, so we can check for that
        return strlen($content) > 0 && !preg_match('/^-- MySQL dump|^-- PostgreSQL|^SQLite format|^-- Dump completed/', $content);
    }

    /**
     * Create temporary file with backup content
     */
    protected function createTempFile(string $content, string $originalName): string
    {
        $extension = pathinfo($originalName, PATHINFO_EXTENSION);

        // Handle compressed files
        if ($extension === 'gz') {
            $tempFile = tempnam(sys_get_temp_dir(), 'db_restore_') . '.sql.gz';
            file_put_contents($tempFile, $content);

            // Decompress if needed
            $decompressedFile = tempnam(sys_get_temp_dir(), 'db_restore_decomp_') . '.sql';
            $process = new Process(['gzip', '-dc', $tempFile]);
            $process->setOutput($decompressedFile);
            $process->mustRun();

            unlink($tempFile);
            return $decompressedFile;
        }

        $tempFile = tempnam(sys_get_temp_dir(), 'db_restore_') . '.sql';
        file_put_contents($tempFile, $content);
        return $tempFile;
    }

    /**
     * Perform database restoration
     */
    protected function performRestoration(array $config, string $backupFile, bool $dropTables): void
    {
        $driver = $config['driver'];

        switch ($driver) {
            case 'mysql':
            case 'mariadb':
                $this->restoreMySQL($config, $backupFile, $dropTables);
                break;

            case 'pgsql':
                $this->restorePostgreSQL($config, $backupFile, $dropTables);
                break;

            case 'sqlite':
                $this->restoreSQLite($config, $backupFile);
                break;

            case 'sqlsrv':
                $this->restoreSQLServer($config, $backupFile, $dropTables);
                break;

            default:
                throw new \Exception("Unsupported database driver: {$driver}");
        }
    }

    /**
     * Restore MySQL/MariaDB database
     */
    protected function restoreMySQL(array $config, string $backupFile, bool $dropTables): void
    {
        $host = $config['host'];
        $port = $config['port'] ?? 3306;
        $database = $config['database'];
        $username = $config['username'];
        $password = $config['password'];

        $this->info("🔄 Restoring MySQL database...");

        // Drop all tables if requested
        if ($dropTables) {
            $this->dropAllMySQLTables($config);
        }

        // Restore from dump
        $command = [
            'mysql',
            '--host=' . $host,
            '--port=' . $port,
            '--user=' . $username,
            '--password=' . $password,
            $database
        ];

        $process = new Process($command);
        $process->setInput(file_get_contents($backupFile));
        $process->setTimeout(3600);

        try {
            $process->mustRun();
        } catch (ProcessFailedException $e) {
            throw new \Exception("MySQL restore failed: " . $e->getMessage());
        }
    }

    /**
     * Drop all MySQL tables
     */
    protected function dropAllMySQLTables(array $config): void
    {
        $this->warn("🗑️  Dropping all existing tables...");

        try {
            // Get all table names
            $tables = DB::select('SHOW TABLES');

            if (!empty($tables)) {
                $tableNames = array_map('current', $tables);
                $dropStatements = array_map(fn($table) => "DROP TABLE IF EXISTS `{$table}`", $tableNames);

                // Execute drop statements
                foreach ($dropStatements as $statement) {
                    DB::statement($statement);
                }
            }
        } catch (\Exception $e) {
            $this->warn("Could not drop tables via query, continuing with restore: " . $e->getMessage());
        }
    }

    /**
     * Restore PostgreSQL database
     */
    protected function restorePostgreSQL(array $config, string $backupFile, bool $dropTables): void
    {
        $host = $config['host'];
        $port = $config['port'] ?? 5432;
        $database = $config['database'];
        $username = $config['username'];
        $password = $config['password'];

        $this->info("🔄 Restoring PostgreSQL database...");

        // Drop all tables if requested
        if ($dropTables) {
            $this->dropAllPostgreSQLTables($config);
        }

        // Restore from dump
        $command = [
            'pg_restore',
            '--host=' . $host,
            '--port=' . $port,
            '--username=' . $username,
            '--dbname=' . $database,
            '--clean',
            '--if-exists',
            $backupFile
        ];

        $env = ['PGPASSWORD' => $password];

        $process = new Process($command, null, $env);
        $process->setTimeout(3600);

        try {
            $process->mustRun();
        } catch (ProcessFailedException $e) {
            throw new \Exception("PostgreSQL restore failed: " . $e->getMessage());
        }
    }

    /**
     * Drop all PostgreSQL tables
     */
    protected function dropAllPostgreSQLTables(array $config): void
    {
        $this->warn("🗑️  Dropping all existing tables...");

        try {
            DB::statement('DROP SCHEMA public CASCADE');
            DB::statement('CREATE SCHEMA public');
        } catch (\Exception $e) {
            $this->warn("Could not drop schema: " . $e->getMessage());
        }
    }

    /**
     * Restore SQLite database
     */
    protected function restoreSQLite(array $config, string $backupFile): void
    {
        $database = database_path($config['database']);

        $this->info("🔄 Restoring SQLite database...");

        // Simply copy the backup file
        copy($backupFile, $database);
    }

    /**
     * Restore SQL Server database
     */
    protected function restoreSQLServer(array $config, string $backupFile, bool $dropTables): void
    {
        $host = $config['host'];
        $port = $config['port'] ?? 1433;
        $database = $config['database'];
        $username = $config['username'];
        $password = $config['password'];

        $this->info("🔄 Restoring SQL Server database...");

        $command = [
            'sqlcmd',
            '-S', "{$host},{$port}",
            '-U', $username,
            '-P', $password,
            '-Q', "RESTORE DATABASE [{$database}] FROM DISK = N'{$backupFile}' WITH REPLACE"
        ];

        $process = new Process($command);
        $process->setTimeout(3600);

        try {
            $process->mustRun();
        } catch (ProcessFailedException $e) {
            throw new \Exception("SQL Server restore failed: " . $e->getMessage());
        }
    }

    /**
     * Verify restoration was successful
     */
    protected function verifyRestoration(): void
    {
        $this->info("✅ Verifying restoration...");

        try {
            // Simple verification - check if we can connect and run a basic query
            $result = DB::select('SELECT 1 as test');
            if (empty($result) || $result[0]->test != 1) {
                throw new \Exception("Database verification failed");
            }
        } catch (\Exception $e) {
            throw new \Exception("Restoration verification failed: " . $e->getMessage());
        }
    }
}