<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Default Queue Connection Name
    |--------------------------------------------------------------------------
    |
    | Laravel's queue supports a variety of backends via a single, unified
    | API, giving you convenient access to each backend using identical
    | syntax for each. The default queue connection is defined below.
    |
    */

    'default' => env('QUEUE_CONNECTION', 'database'),

    /*
    |--------------------------------------------------------------------------
    | Queue Connections
    |--------------------------------------------------------------------------
    |
    | Here you may configure the connection options for every queue backend
    | used by your application. An example configuration is provided for
    | each backend supported by Laravel. You're also free to add more.
    |
    | Drivers: "sync", "database", "beanstalkd", "sqs", "redis",
    |          "deferred", "failover", "null"
    |
    */

    'connections' => [

        'sync' => [
            'driver' => 'sync',
        ],

        'database' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            'queue' => env('DB_QUEUE', 'default'),
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 300), // 5 minutes
            'after_commit' => false,
            'timeout' => env('DB_QUEUE_TIMEOUT', 300), // Job timeout in seconds
            'max_tries' => env('DB_QUEUE_MAX_TRIES', 3), // Maximum retry attempts
            'backoff' => [60, 300, 900], // Exponential backoff in seconds
            'memory' => env('DB_QUEUE_MEMORY', 128), // Memory limit in MB
            'sleep' => env('DB_QUEUE_SLEEP', 3), // Sleep time between jobs
            'max_jobs' => env('DB_QUEUE_MAX_JOBS', 1000), // Max jobs per worker
            'max_exceptions' => env('DB_QUEUE_MAX_EXCEPTIONS', 3), // Max exceptions before stopping
        ],

        // Domain-specific queues for better organization and monitoring
        'sales' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            'queue' => 'sales',
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 300),
            'after_commit' => false,
            'timeout' => env('DB_QUEUE_TIMEOUT', 300),
            'max_tries' => env('DB_QUEUE_MAX_TRIES', 3),
            'backoff' => [60, 300, 900],
            'memory' => env('DB_QUEUE_MEMORY', 128),
            'sleep' => env('DB_QUEUE_SLEEP', 3),
            'max_jobs' => env('DB_QUEUE_MAX_JOBS', 1000),
            'max_exceptions' => env('DB_QUEUE_MAX_EXCEPTIONS', 3),
        ],

        'purchasing' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            'queue' => 'purchasing',
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 300),
            'after_commit' => false,
            'timeout' => env('DB_QUEUE_TIMEOUT', 300),
            'max_tries' => env('DB_QUEUE_MAX_TRIES', 3),
            'backoff' => [60, 300, 900],
            'memory' => env('DB_QUEUE_MEMORY', 128),
            'sleep' => env('DB_QUEUE_SLEEP', 3),
            'max_jobs' => env('DB_QUEUE_MAX_JOBS', 1000),
            'max_exceptions' => env('DB_QUEUE_MAX_EXCEPTIONS', 3),
        ],

        'inventory' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            'queue' => 'inventory',
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 300),
            'after_commit' => false,
            'timeout' => env('DB_QUEUE_TIMEOUT', 600), // Longer timeout for inventory operations
            'max_tries' => env('DB_QUEUE_MAX_TRIES', 3),
            'backoff' => [60, 300, 900],
            'memory' => env('DB_QUEUE_MEMORY', 256), // Higher memory for inventory processing
            'sleep' => env('DB_QUEUE_SLEEP', 3),
            'max_jobs' => env('DB_QUEUE_MAX_JOBS', 1000),
            'max_exceptions' => env('DB_QUEUE_MAX_EXCEPTIONS', 3),
        ],

        'accounting' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            'queue' => 'accounting',
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 300),
            'after_commit' => false,
            'timeout' => env('DB_QUEUE_TIMEOUT', 600), // Longer timeout for financial calculations
            'max_tries' => env('DB_QUEUE_MAX_TRIES', 3),
            'backoff' => [60, 300, 900],
            'memory' => env('DB_QUEUE_MEMORY', 256), // Higher memory for accounting operations
            'sleep' => env('DB_QUEUE_SLEEP', 3),
            'max_jobs' => env('DB_QUEUE_MAX_JOBS', 1000),
            'max_exceptions' => env('DB_QUEUE_MAX_EXCEPTIONS', 3),
        ],

        'humanresources' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            'queue' => 'humanresources',
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 300),
            'after_commit' => false,
            'timeout' => env('DB_QUEUE_TIMEOUT', 300),
            'max_tries' => env('DB_QUEUE_MAX_TRIES', 3),
            'backoff' => [60, 300, 900],
            'memory' => env('DB_QUEUE_MEMORY', 128),
            'sleep' => env('DB_QUEUE_SLEEP', 3),
            'max_jobs' => env('DB_QUEUE_MAX_JOBS', 1000),
            'max_exceptions' => env('DB_QUEUE_MAX_EXCEPTIONS', 3),
        ],

        // High priority queue for critical operations
        'high-priority' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            'queue' => 'high-priority',
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 180), // Shorter retry for high priority
            'after_commit' => false,
            'timeout' => env('HIGH_PRIORITY_QUEUE_TIMEOUT', 180), // Shorter timeout for urgent tasks
            'max_tries' => env('HIGH_PRIORITY_QUEUE_MAX_TRIES', 5), // More retries for critical jobs
            'backoff' => [30, 60, 120, 240, 480], // Aggressive backoff
            'memory' => env('HIGH_PRIORITY_QUEUE_MEMORY', 256), // Higher memory for critical operations
            'sleep' => env('HIGH_PRIORITY_QUEUE_SLEEP', 1), // Faster processing
            'max_jobs' => env('HIGH_PRIORITY_QUEUE_MAX_JOBS', 500), // Fewer jobs per worker to maintain speed
            'max_exceptions' => env('HIGH_PRIORITY_QUEUE_MAX_EXCEPTIONS', 5),
        ],

        // Dead letter queue for failed jobs that need manual review
        'dead-letter' => [
            'driver' => 'database',
            'connection' => env('DB_QUEUE_CONNECTION'),
            'table' => env('DB_QUEUE_TABLE', 'jobs'),
            'queue' => 'dead-letter',
            'retry_after' => (int) env('DB_QUEUE_RETRY_AFTER', 3600), // 1 hour
            'after_commit' => false,
            'timeout' => env('DEAD_LETTER_QUEUE_TIMEOUT', 300), // Moderate timeout for processing dead letters
            'max_tries' => env('DEAD_LETTER_QUEUE_MAX_TRIES', 1), // Only try once for dead letters
            'backoff' => [], // No backoff for dead letters
            'memory' => env('DEAD_LETTER_QUEUE_MEMORY', 128),
            'sleep' => env('DEAD_LETTER_QUEUE_SLEEP', 5), // Slower processing for manual review items
            'max_jobs' => env('DEAD_LETTER_QUEUE_MAX_JOBS', 100), // Limited jobs for dead letters
            'max_exceptions' => env('DEAD_LETTER_QUEUE_MAX_EXCEPTIONS', 1),
        ],

        'beanstalkd' => [
            'driver' => 'beanstalkd',
            'host' => env('BEANSTALKD_QUEUE_HOST', 'localhost'),
            'queue' => env('BEANSTALKD_QUEUE', 'default'),
            'retry_after' => (int) env('BEANSTALKD_QUEUE_RETRY_AFTER', 90),
            'block_for' => 0,
            'after_commit' => false,
        ],

        'sqs' => [
            'driver' => 'sqs',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'prefix' => env('SQS_PREFIX', 'https://sqs.us-east-1.amazonaws.com/your-account-id'),
            'queue' => env('SQS_QUEUE', 'default'),
            'suffix' => env('SQS_SUFFIX'),
            'region' => env('AWS_DEFAULT_REGION', 'us-east-1'),
            'after_commit' => false,
        ],

        'redis' => [
            'driver' => 'redis',
            'connection' => env('REDIS_QUEUE_CONNECTION', 'default'),
            'queue' => env('REDIS_QUEUE', 'default'),
            'retry_after' => (int) env('REDIS_QUEUE_RETRY_AFTER', 90),
            'block_for' => null,
            'after_commit' => false,
        ],

        'deferred' => [
            'driver' => 'deferred',
        ],

        'failover' => [
            'driver' => 'failover',
            'connections' => [
                'database',
                'deferred',
            ],
        ],

    ],

    /*
    |--------------------------------------------------------------------------
    | Job Batching
    |--------------------------------------------------------------------------
    |
    | The following options configure the database and table that store job
    | batching information. These options can be updated to any database
    | connection and table which has been defined by your application.
    |
    */

    'batching' => [
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'job_batches',
    ],

    /*
    |--------------------------------------------------------------------------
    | Failed Queue Jobs
    |--------------------------------------------------------------------------
    |
    | These options configure the behavior of failed queue job logging so you
    | can control how and where failed jobs are stored. Laravel ships with
    | support for storing failed jobs in a simple file or in a database.
    |
    | Supported drivers: "database-uuids", "dynamodb", "file", "null"
    |
    */

    'failed' => [
        'driver' => env('QUEUE_FAILED_DRIVER', 'database-uuids'),
        'database' => env('DB_CONNECTION', 'sqlite'),
        'table' => 'failed_jobs',
    ],

    /*
    |--------------------------------------------------------------------------
    | Queue Monitoring Configuration
    |--------------------------------------------------------------------------
    |
    | Configuration for monitoring queue health and performance
    |
    */

    'monitoring' => [
        'enabled' => env('QUEUE_MONITORING_ENABLED', true),
        'metrics' => [
            'queue_sizes' => true,
            'processing_times' => true,
            'failure_rates' => true,
            'retry_counts' => true,
            'memory_usage' => true,
            'throughput' => true,
            'worker_performance' => true,
        ],
        'alerts' => [
            'queue_size_threshold' => env('QUEUE_SIZE_ALERT_THRESHOLD', 100),
            'failure_rate_threshold' => env('QUEUE_FAILURE_RATE_THRESHOLD', 0.1), // 10%
            'processing_time_threshold' => env('QUEUE_PROCESSING_TIME_THRESHOLD', 300), // 5 minutes
            'memory_threshold' => env('QUEUE_MEMORY_THRESHOLD', 512), // MB
            'throughput_drop_threshold' => env('QUEUE_THROUGHPUT_DROP_THRESHOLD', 0.5), // 50% drop
        ],
        'dead_letter' => [
            'enabled' => env('DEAD_LETTER_QUEUE_ENABLED', true),
            'max_retries' => env('DEAD_LETTER_MAX_RETRIES', 3),
            'auto_move_to_dead_letter' => env('AUTO_MOVE_TO_DEAD_LETTER', true),
        ],
        'performance' => [
            'enable_job_chunking' => env('QUEUE_JOB_CHUNKING_ENABLED', true),
            'chunk_size' => env('QUEUE_CHUNK_SIZE', 100),
            'enable_memory_monitoring' => env('QUEUE_MEMORY_MONITORING_ENABLED', true),
            'memory_check_interval' => env('QUEUE_MEMORY_CHECK_INTERVAL', 10), // seconds
            'enable_auto_scaling' => env('QUEUE_AUTO_SCALING_ENABLED', false),
            'scaling_threshold' => env('QUEUE_SCALING_THRESHOLD', 50), // queue size threshold
        ],
    ],

];
