<?php

namespace App\Shared\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Multi-level caching manager with Redis primary and Database secondary
 * Implements intelligent cache invalidation and performance monitoring
 */
class MultiLevelCacheManager
{
    private const CACHE_LEVELS = ['redis', 'database'];
    private const DEFAULT_TTL = 3600; // 1 hour
    private const REPORT_TTL = 1800; // 30 minutes for reports
    private const QUERY_TTL = 900; // 15 minutes for frequent queries

    /**
     * Cache data with multi-level strategy
     */
    public function remember(string $key, callable $callback, ?int $ttl = null, array $tags = []): mixed
    {
        $ttl = $ttl ?? self::DEFAULT_TTL;

        // Try Redis first
        if ($this->isRedisAvailable()) {
            try {
                $cacheKey = $this->getRedisKey($key);
                if (!empty($tags)) {
                    return Cache::store('redis')->tags($tags)->remember($cacheKey, $ttl, function () use ($callback, $key) {
                        $data = $callback();
                        $this->storeInDatabase($key, $data, $ttl, $tags);
                        return $data;
                    });
                } else {
                    return Cache::store('redis')->remember($cacheKey, $ttl, function () use ($callback, $key, $ttl, $tags) {
                        $data = $callback();
                        $this->storeInDatabase($key, $data, $ttl, $tags);
                        return $data;
                    });
                }
            } catch (\Exception $e) {
                Log::warning('Redis cache failed, falling back to database', [
                    'key' => $key,
                    'error' => $e->getMessage()
                ]);
            }
        }

        // Fallback to database cache
        return $this->rememberInDatabase($key, $callback, $ttl, $tags);
    }

    /**
     * Get cached data from multi-level cache
     */
    public function get(string $key): mixed
    {
        // Try Redis first
        if ($this->isRedisAvailable()) {
            try {
                $cacheKey = $this->getRedisKey($key);
                $data = Cache::store('redis')->get($cacheKey);
                if ($data !== null) {
                    return $data;
                }
            } catch (\Exception $e) {
                Log::warning('Redis get failed', ['key' => $key, 'error' => $e->getMessage()]);
            }
        }

        // Try database cache
        return $this->getFromDatabase($key);
    }

    /**
     * Store data in cache
     */
    public function put(string $key, mixed $value, ?int $ttl = null, array $tags = []): bool
    {
        $ttl = $ttl ?? self::DEFAULT_TTL;
        $stored = false;

        // Store in Redis
        if ($this->isRedisAvailable()) {
            try {
                $cacheKey = $this->getRedisKey($key);
                if (!empty($tags)) {
                    Cache::store('redis')->tags($tags)->put($cacheKey, $value, $ttl);
                } else {
                    Cache::store('redis')->put($cacheKey, $value, $ttl);
                }
                $stored = true;
            } catch (\Exception $e) {
                Log::warning('Redis put failed', ['key' => $key, 'error' => $e->getMessage()]);
            }
        }

        // Store in database as backup
        $this->storeInDatabase($key, $value, $ttl, $tags);
        return $stored;
    }

    /**
     * Check if key exists in cache
     */
    public function has(string $key): bool
    {
        // Check Redis first
        if ($this->isRedisAvailable()) {
            try {
                $cacheKey = $this->getRedisKey($key);
                if (Cache::store('redis')->has($cacheKey)) {
                    return true;
                }
            } catch (\Exception $e) {
                // Continue to database check
            }
        }

        // Check database
        return $this->hasInDatabase($key);
    }

    /**
     * Remove from cache
     */
    public function forget(string $key): bool
    {
        $forgot = false;

        // Remove from Redis
        if ($this->isRedisAvailable()) {
            try {
                $cacheKey = $this->getRedisKey($key);
                $forgot = Cache::store('redis')->forget($cacheKey);
            } catch (\Exception $e) {
                Log::warning('Redis forget failed', ['key' => $key, 'error' => $e->getMessage()]);
            }
        }

        // Remove from database
        $this->forgetFromDatabase($key);
        return $forgot;
    }

    /**
     * Clear cache by tags
     */
    public function forgetTags(array $tags): bool
    {
        $forgot = false;

        // Clear Redis tags
        if ($this->isRedisAvailable()) {
            try {
                Cache::store('redis')->tags($tags)->flush();
                $forgot = true;
            } catch (\Exception $e) {
                Log::warning('Redis tags flush failed', ['tags' => $tags, 'error' => $e->getMessage()]);
            }
        }

        // Clear database tags
        $this->forgetTagsFromDatabase($tags);
        return $forgot;
    }

    /**
     * Get or set cache with smart TTL based on content type
     */
    public function rememberSmart(string $key, callable $callback, string $type = 'default', array $tags = []): mixed
    {
        $ttl = $this->getSmartTtl($type);
        return $this->remember($key, $callback, $ttl, $tags);
    }

    /**
     * Smart cache invalidation based on entity changes
     */
    public function invalidateEntityCache(string $entityType, ?int $entityId = null, array $additionalTags = []): void
    {
        $tags = [$entityType];

        if ($entityId) {
            $tags[] = "{$entityType}:{$entityId}";
        }

        $tags = array_merge($tags, $additionalTags);

        // Invalidate related caches
        $relatedTags = $this->getRelatedCacheTags($entityType, $entityId);
        $tags = array_merge($tags, $relatedTags);

        $this->forgetTags($tags);

        Log::info('Entity cache invalidated', [
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'tags' => $tags
        ]);
    }

    /**
     * Warm up frequently accessed caches
     */
    public function warmupCache(array $cacheConfigs): void
    {
        foreach ($cacheConfigs as $config) {
            try {
                $key = $config['key'];
                $callback = $config['callback'];
                $ttl = $config['ttl'] ?? null;
                $tags = $config['tags'] ?? [];

                if (!$this->has($key)) {
                    $this->remember($key, $callback, $ttl, $tags);
                    Log::info('Cache warmed up', ['key' => $key]);
                }
            } catch (\Exception $e) {
                Log::error('Cache warmup failed', [
                    'key' => $key ?? 'unknown',
                    'error' => $e->getMessage()
                ]);
            }
        }
    }

    /**
     * Get cache statistics
     */
    public function getCacheStats(): array
    {
        $stats = [
            'redis_available' => $this->isRedisAvailable(),
            'database_available' => true, // Assume database is always available
            'levels' => self::CACHE_LEVELS
        ];

        if ($this->isRedisAvailable()) {
            try {
                $redis = Cache::store('redis')->getStore()->connection();
                $stats['redis_info'] = $redis->info();
            } catch (\Exception $e) {
                $stats['redis_error'] = $e->getMessage();
            }
        }

        return $stats;
    }

    // Private helper methods

    private function isRedisAvailable(): bool
    {
        // Only check Redis if it's the configured cache store
        if (config('cache.default') !== 'redis') {
            return false;
        }

        try {
            Cache::store('redis')->getStore()->connection()->ping();
            return true;
        } catch (\Exception $e) {
            return false;
        }
    }

    private function getRedisKey(string $key): string
    {
        return "ml:{$key}";
    }

    private function getSmartTtl(string $type): int
    {
        return match ($type) {
            'report' => self::REPORT_TTL,
            'query' => self::QUERY_TTL,
            'static' => self::DEFAULT_TTL * 24, // 24 hours for static data
            default => self::DEFAULT_TTL
        };
    }

    private function getRelatedCacheTags(string $entityType, ?int $entityId): array
    {
        $relatedTags = [];

        // Define relationships between entities for cache invalidation
        $relationships = [
            'sales_invoice' => ['sales_report', 'financial_report', 'customer', 'product'],
            'purchase_invoice' => ['purchase_report', 'financial_report', 'supplier', 'product'],
            'inventory' => ['inventory_report', 'product'],
            'product' => ['inventory_report', 'sales_report', 'product'],
            'customer' => ['sales_report', 'customer'],
            'supplier' => ['purchase_report', 'supplier'],
            'journal_entry' => ['financial_report', 'accounting'],
            'user' => ['user', 'role', 'permission']
        ];

        if (isset($relationships[$entityType])) {
            $relatedTags = $relationships[$entityType];
        }

        return $relatedTags;
    }

    // Database cache methods

    private function rememberInDatabase(string $key, callable $callback, int $ttl, array $tags = []): mixed
    {
        $cacheKey = "db:{$key}";

        return Cache::store('database')->remember($cacheKey, $ttl, function () use ($callback, $key, $tags, $ttl) {
            $data = $callback();
            $this->storeCacheMetadata($key, $tags, $ttl);
            return $data;
        });
    }

    private function getFromDatabase(string $key): mixed
    {
        $cacheKey = "db:{$key}";
        return Cache::store('database')->get($cacheKey);
    }

    private function hasInDatabase(string $key): bool
    {
        $cacheKey = "db:{$key}";
        return Cache::store('database')->has($cacheKey);
    }

    private function forgetFromDatabase(string $key): bool
    {
        $cacheKey = "db:{$key}";
        return Cache::store('database')->forget($cacheKey);
    }

    private function forgetTagsFromDatabase(array $tags): bool
    {
        // Database cache doesn't support tags natively, so we clear by pattern
        // This is a simplified implementation
        return Cache::store('database')->flush();
    }

    private function storeInDatabase(string $key, mixed $value, int $ttl, array $tags = []): void
    {
        try {
            $cacheKey = "db:{$key}";
            Cache::store('database')->put($cacheKey, $value, $ttl);
            $this->storeCacheMetadata($key, $tags, $ttl);
        } catch (\Exception $e) {
            Log::warning('Database cache storage failed', [
                'key' => $key,
                'error' => $e->getMessage()
            ]);
        }
    }

    private function storeCacheMetadata(string $key, array $tags, int $ttl): void
    {
        // Store metadata for cache management (optional)
        // This could be used for cache analysis and cleanup
        try {
            DB::table('cache_metadata')->updateOrInsert(
                ['cache_key' => $key],
                [
                    'tags' => json_encode($tags),
                    'ttl' => $ttl,
                    'created_at' => now(),
                    'updated_at' => now()
                ]
            );
        } catch (\Exception $e) {
            // Silently fail if metadata table doesn't exist
        }
    }
}