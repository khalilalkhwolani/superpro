<?php

namespace App\Shared\Caching;

use App\Shared\Services\MultiLevelCacheManager;
use Illuminate\Database\Eloquent\Model;

/**
 * Trait for adding multi-level caching capabilities to repositories
 */
trait CacheableRepository
{
    protected MultiLevelCacheManager $cacheManager;

    /**
     * Cache TTL in seconds (default 1 hour)
     */
    protected int $cacheTtl = 3600;

    /**
     * Cache prefix for this repository
     */
    protected string $cachePrefix = '';

    /**
     * Cache tags for this repository
     */
    protected array $cacheTags = [];

    /**
     * Initialize cache manager
     */
    protected function initializeCache(): void
    {
        if (!isset($this->cacheManager)) {
            $this->cacheManager = app(MultiLevelCacheManager::class);
        }

        // Set default cache prefix if not set
        if (empty($this->cachePrefix)) {
            $this->cachePrefix = strtolower(class_basename($this));
        }

        // Set default cache tags if not set
        if (empty($this->cacheTags)) {
            $this->cacheTags = [$this->cachePrefix];
        }
    }

    /**
     * Get cache key for a specific method and parameters
     */
    protected function getCacheKey(string $method, ...$params): string
    {
        $key = $this->cachePrefix . ':' . $method;

        if (!empty($params)) {
            $key .= ':' . md5(serialize($params));
        }

        return $key;
    }

    /**
     * Get cached data or execute callback and cache result
     */
    protected function remember(string $key, callable $callback, ?int $ttl = null, array $additionalTags = [])
    {
        $this->initializeCache();
        $ttl = $ttl ?? $this->cacheTtl;
        $tags = array_merge($this->cacheTags, $additionalTags);

        return $this->cacheManager->remember($key, $callback, $ttl, $tags);
    }

    /**
     * Get cached data or execute callback and cache result with smart TTL
     */
    protected function rememberSmart(string $key, callable $callback, string $type = 'query', array $additionalTags = [])
    {
        $this->initializeCache();
        $tags = array_merge($this->cacheTags, $additionalTags);

        return $this->cacheManager->rememberSmart($key, $callback, $type, $tags);
    }

    /**
     * Get cached data or execute callback and cache result with tags
     */
    protected function rememberWithTags(array $tags, string $key, callable $callback, ?int $ttl = null)
    {
        $this->initializeCache();
        $ttl = $ttl ?? $this->cacheTtl;
        $tags = array_merge($this->cacheTags, $tags);

        return $this->cacheManager->remember($key, $callback, $ttl, $tags);
    }

    /**
     * Store data in cache
     */
    protected function put(string $key, mixed $value, ?int $ttl = null, array $additionalTags = []): bool
    {
        $this->initializeCache();
        $ttl = $ttl ?? $this->cacheTtl;
        $tags = array_merge($this->cacheTags, $additionalTags);

        return $this->cacheManager->put($key, $value, $ttl, $tags);
    }

    /**
     * Check if key exists in cache
     */
    protected function has(string $key): bool
    {
        $this->initializeCache();
        return $this->cacheManager->has($key);
    }

    /**
     * Clear cache for specific key
     */
    protected function forget(string $key): bool
    {
        $this->initializeCache();
        return $this->cacheManager->forget($key);
    }

    /**
     * Clear cache for specific tags
     */
    protected function forgetTags(array $tags): bool
    {
        $this->initializeCache();
        $tags = array_merge($this->cacheTags, $tags);
        return $this->cacheManager->forgetTags($tags);
    }

    /**
     * Clear all cache for this repository
     */
    protected function clearRepositoryCache(): bool
    {
        $this->initializeCache();
        return $this->cacheManager->forgetTags($this->cacheTags);
    }

    /**
     * Invalidate cache when model is updated
     */
    protected function invalidateOnModelChange(Model $model, array $additionalTags = []): void
    {
        $this->initializeCache();
        $tags = array_merge($this->cacheTags, $additionalTags);

        // Get entity type from model
        $entityType = strtolower(class_basename($model));
        $entityId = $model->getKey();

        $this->cacheManager->invalidateEntityCache($entityType, $entityId, $tags);
    }

    /**
     * Set cache TTL for this repository
     */
    public function setCacheTtl(int $ttl): self
    {
        $this->cacheTtl = $ttl;
        return $this;
    }

    /**
     * Get cache TTL
     */
    public function getCacheTtl(): int
    {
        return $this->cacheTtl;
    }

    /**
     * Set cache tags for this repository
     */
    public function setCacheTags(array $tags): self
    {
        $this->cacheTags = $tags;
        return $this;
    }

    /**
     * Get cache tags
     */
    public function getCacheTags(): array
    {
        return $this->cacheTags;
    }

    /**
     * Cache frequently accessed queries
     */
    protected function cacheQuery(string $queryName, callable $queryCallback, array $params = [], ?int $ttl = null): mixed
    {
        $cacheKey = $this->getCacheKey($queryName, $params);
        return $this->rememberSmart($cacheKey, $queryCallback, 'query');
    }

    /**
     * Cache reports with appropriate TTL
     */
    protected function cacheReport(string $reportName, callable $reportCallback, array $params = []): mixed
    {
        $cacheKey = $this->getCacheKey($reportName, $params);
        return $this->rememberSmart($cacheKey, $reportCallback, 'report', ['report']);
    }

    /**
     * Warm up cache for frequently accessed data
     */
    protected function warmupCache(array $cacheConfigs): void
    {
        $this->initializeCache();
        $this->cacheManager->warmupCache($cacheConfigs);
    }
}