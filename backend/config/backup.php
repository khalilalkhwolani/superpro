<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Backup Configuration
    |--------------------------------------------------------------------------
    |
    | This file contains the configuration for the backup and recovery system.
    | It defines security settings, storage options, and operational parameters.
    |
    */

    'enabled' => env('BACKUP_ENABLED', true),

    /*
    |--------------------------------------------------------------------------
    | Security Configuration
    |--------------------------------------------------------------------------
    */

    'security' => [
        'encryption' => [
            'enabled' => env('BACKUP_ENCRYPTION_ENABLED', true),
            'algorithm' => env('BACKUP_ENCRYPTION_ALGORITHM', 'AES-256-CBC'),
            'key_rotation_days' => env('BACKUP_KEY_ROTATION_DAYS', 90),
        ],

        'access_control' => [
            'require_permission' => env('BACKUP_REQUIRE_PERMISSION', true),
            'permission_name' => env('BACKUP_PERMISSION_NAME', 'manage-backups'),
            'audit_log' => env('BACKUP_AUDIT_LOG', true),
        ],

        'rate_limiting' => [
            'enabled' => env('BACKUP_RATE_LIMITING_ENABLED', true),
            'max_attempts' => env('BACKUP_RATE_LIMIT_MAX_ATTEMPTS', 10),
            'decay_minutes' => env('BACKUP_RATE_LIMIT_DECAY_MINUTES', 1),
        ],

        'file_permissions' => [
            'backup_files' => env('BACKUP_FILE_PERMISSIONS', 0600),
            'backup_directories' => env('BACKUP_DIR_PERMISSIONS', 0700),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Storage Configuration
    |--------------------------------------------------------------------------
    */

    'storage' => [
        'local' => [
            'enabled' => env('BACKUP_LOCAL_ENABLED', true),
            'path' => env('BACKUP_LOCAL_PATH', storage_path('backups')),
            'retention_days' => env('BACKUP_LOCAL_RETENTION_DAYS', 30),
        ],

        'remote' => [
            'enabled' => env('BACKUP_REMOTE_ENABLED', false),
            'driver' => env('BACKUP_REMOTE_DRIVER', 's3'), // s3, ftp, sftp
            'retention_days' => env('BACKUP_REMOTE_RETENTION_DAYS', 90),
        ],

        'secure' => [
            'enabled' => env('BACKUP_SECURE_ENABLED', true),
            'path' => env('BACKUP_SECURE_PATH', storage_path('secure_backups')),
            'additional_encryption' => env('BACKUP_SECURE_ADDITIONAL_ENCRYPTION', true),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Backup Types Configuration
    |--------------------------------------------------------------------------
    */

    'types' => [
        'database' => [
            'enabled' => env('BACKUP_DATABASE_ENABLED', true),
            'compress' => env('BACKUP_DATABASE_COMPRESS', true),
            'verify' => env('BACKUP_DATABASE_VERIFY', true),
            'max_execution_time' => env('BACKUP_DATABASE_MAX_TIME', 3600), // seconds
        ],

        'files' => [
            'enabled' => env('BACKUP_FILES_ENABLED', true),
            'compress' => env('BACKUP_FILES_COMPRESS', true),
            'verify' => env('BACKUP_FILES_VERIFY', true),
            'include_config' => env('BACKUP_FILES_INCLUDE_CONFIG', true),
            'include_storage' => env('BACKUP_FILES_INCLUDE_STORAGE', true),
            'exclude_patterns' => env('BACKUP_FILES_EXCLUDE_PATTERNS', '*.log,*.tmp,*.cache'),
            'max_execution_time' => env('BACKUP_FILES_MAX_TIME', 1800), // seconds
        ],

        'system' => [
            'enabled' => env('BACKUP_SYSTEM_ENABLED', true),
            'include_env' => env('BACKUP_SYSTEM_INCLUDE_ENV', false), // Careful with this!
            'verify' => env('BACKUP_SYSTEM_VERIFY', true),
            'max_execution_time' => env('BACKUP_SYSTEM_MAX_TIME', 7200), // seconds
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Scheduling Configuration
    |--------------------------------------------------------------------------
    */

    'schedule' => [
        'system_backup' => [
            'enabled' => env('BACKUP_SCHEDULE_SYSTEM_ENABLED', true),
            'cron' => env('BACKUP_SCHEDULE_SYSTEM_CRON', '0 2 * * *'), // Daily at 2 AM
            'without_overlapping' => env('BACKUP_SCHEDULE_SYSTEM_OVERLAP', true),
        ],

        'database_backup' => [
            'enabled' => env('BACKUP_SCHEDULE_DATABASE_ENABLED', true),
            'cron' => env('BACKUP_SCHEDULE_DATABASE_CRON', '0 */6 * * *'), // Every 6 hours
            'without_overlapping' => env('BACKUP_SCHEDULE_DATABASE_OVERLAP', true),
        ],

        'files_backup' => [
            'enabled' => env('BACKUP_SCHEDULE_FILES_ENABLED', true),
            'cron' => env('BACKUP_SCHEDULE_FILES_CRON', '0 3 * * *'), // Daily at 3 AM
            'without_overlapping' => env('BACKUP_SCHEDULE_FILES_OVERLAP', true),
        ],

        'cleanup' => [
            'enabled' => env('BACKUP_SCHEDULE_CLEANUP_ENABLED', true),
            'cron' => env('BACKUP_SCHEDULE_CLEANUP_CRON', '0 4 * * 0'), // Weekly Sunday 4 AM
            'without_overlapping' => env('BACKUP_SCHEDULE_CLEANUP_OVERLAP', true),
        ],

        'verification' => [
            'enabled' => env('BACKUP_SCHEDULE_VERIFY_ENABLED', true),
            'cron' => env('BACKUP_SCHEDULE_VERIFY_CRON', '0 6 * * *'), // Daily at 6 AM
            'without_overlapping' => env('BACKUP_SCHEDULE_VERIFY_OVERLAP', true),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Monitoring and Notifications
    |--------------------------------------------------------------------------
    */

    'monitoring' => [
        'enabled' => env('BACKUP_MONITORING_ENABLED', true),

        'alerts' => [
            'on_failure' => env('BACKUP_ALERT_ON_FAILURE', true),
            'on_success' => env('BACKUP_ALERT_ON_SUCCESS', false),
            'on_verification_failure' => env('BACKUP_ALERT_ON_VERIFY_FAILURE', true),
        ],

        'notifications' => [
            'channels' => env('BACKUP_NOTIFICATION_CHANNELS', 'log,database'), // log, database, mail, slack
            'email_recipients' => env('BACKUP_NOTIFICATION_EMAILS', ''),
        ],

        'metrics' => [
            'enabled' => env('BACKUP_METRICS_ENABLED', true),
            'retention_days' => env('BACKUP_METRICS_RETENTION_DAYS', 90),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Recovery Configuration
    |--------------------------------------------------------------------------
    */

    'recovery' => [
        'confirmation_required' => env('BACKUP_RECOVERY_CONFIRMATION', true),
        'create_backup_before_restore' => env('BACKUP_RECOVERY_BACKUP_FIRST', true),
        'max_execution_time' => env('BACKUP_RECOVERY_MAX_TIME', 7200), // seconds

        'database' => [
            'drop_tables' => env('BACKUP_RECOVERY_DB_DROP_TABLES', false),
            'verify_after_restore' => env('BACKUP_RECOVERY_DB_VERIFY', true),
        ],

        'files' => [
            'overwrite_existing' => env('BACKUP_RECOVERY_FILES_OVERWRITE', false),
            'verify_after_restore' => env('BACKUP_RECOVERY_FILES_VERIFY', true),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Performance Configuration
    |--------------------------------------------------------------------------
    */

    'performance' => [
        'concurrency' => [
            'max_parallel_backups' => env('BACKUP_MAX_PARALLEL', 1),
            'queue_backups' => env('BACKUP_QUEUE_BACKUPS', true),
        ],

        'compression' => [
            'level' => env('BACKUP_COMPRESSION_LEVEL', 6), // 1-9, 6 is default
            'algorithm' => env('BACKUP_COMPRESSION_ALGORITHM', 'gzip'),
        ],

        'chunking' => [
            'enabled' => env('BACKUP_CHUNKING_ENABLED', false),
            'size_mb' => env('BACKUP_CHUNKING_SIZE_MB', 100),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Environment-Specific Settings
    |--------------------------------------------------------------------------
    */

    'environments' => [
        'production' => [
            'encryption_required' => true,
            'remote_backup_required' => true,
            'verification_required' => true,
            'retention_days' => 90,
        ],

        'staging' => [
            'encryption_required' => true,
            'remote_backup_required' => false,
            'verification_required' => true,
            'retention_days' => 30,
        ],

        'development' => [
            'encryption_required' => false,
            'remote_backup_required' => false,
            'verification_required' => false,
            'retention_days' => 7,
        ],

        'testing' => [
            'encryption_required' => false,
            'remote_backup_required' => false,
            'verification_required' => false,
            'retention_days' => 1,
        ],
    ],
];