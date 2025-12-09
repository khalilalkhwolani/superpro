<?php

namespace Tests;

use Tests\TestCase;
use Illuminate\Support\Facades\DB;

/**
 * Base test case for performance tests
 */
class PerformanceTestCase extends TestCase
{
    /**
     * Measure execution time and resources for a test function
     */
    protected function measureExecutionTime(string $operationName, callable $test): array
    {
        $startTime = microtime(true);
        $startMemory = memory_get_usage(true);
        
        // Flush and enable query logging
        DB::flushQueryLog();
        DB::enableQueryLog();
        $startQueryCount = count(DB::getQueryLog());

        try {
            $result = $test();

            $endTime = microtime(true);
            $endMemory = memory_get_usage(true);
            $endQueryCount = count(DB::getQueryLog());

            return [
                'duration' => round(($endTime - $startTime) * 1000, 2), // milliseconds
                'memory_used' => $endMemory - $startMemory,
                'queries_executed' => $endQueryCount - $startQueryCount,
                'result' => $result,
            ];
        } finally {
            DB::disableQueryLog();
        }
    }
}