<?php

namespace App\Shared\Services;

use App\Shared\Services\MultiLevelCacheManager;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Log;

/**
 * Smart cache invalidation service that listens to domain events
 * and invalidates related caches intelligently
 */
class SmartCacheInvalidationService
{
    protected MultiLevelCacheManager $cacheManager;

    // Cache invalidation rules mapping events to cache tags
    protected array $invalidationRules = [
        // Sales domain events
        'App\Domains\Sales\Events\SalesInvoiceCreated' => [
            'tags' => ['sales_report', 'financial_report', 'sales_invoice'],
            'related_entities' => ['customer', 'product']
        ],
        'App\Domains\Sales\Events\SalesInvoiceUpdated' => [
            'tags' => ['sales_report', 'financial_report', 'sales_invoice'],
            'related_entities' => ['customer', 'product']
        ],
        'App\Domains\Sales\Events\SalesInvoiceDeleted' => [
            'tags' => ['sales_report', 'financial_report', 'sales_invoice'],
            'related_entities' => ['customer', 'product']
        ],
        'App\Domains\Sales\Events\SalesOrderCreated' => [
            'tags' => ['sales_report', 'sales_order'],
            'related_entities' => ['customer', 'product']
        ],
        'App\Domains\Sales\Events\SalesOrderUpdated' => [
            'tags' => ['sales_report', 'sales_order'],
            'related_entities' => ['customer', 'product']
        ],
        'App\Domains\Sales\Events\CustomerCreated' => [
            'tags' => ['customer', 'sales_report'],
            'related_entities' => []
        ],
        'App\Domains\Sales\Events\CustomerUpdated' => [
            'tags' => ['customer', 'sales_report'],
            'related_entities' => []
        ],

        // Inventory domain events
        'App\Domains\Inventory\Events\StockAdjusted' => [
            'tags' => ['inventory_report', 'inventory', 'product'],
            'related_entities' => ['product', 'warehouse']
        ],
        'App\Domains\Inventory\Events\InventoryMovementCreated' => [
            'tags' => ['inventory_report', 'inventory_movement'],
            'related_entities' => ['product', 'warehouse']
        ],
        'App\Domains\Inventory\Events\ProductCreated' => [
            'tags' => ['product', 'inventory_report', 'sales_report'],
            'related_entities' => []
        ],
        'App\Domains\Inventory\Events\ProductUpdated' => [
            'tags' => ['product', 'inventory_report', 'sales_report'],
            'related_entities' => []
        ],

        // Accounting domain events
        'App\Domains\Accounting\Events\JournalEntryPosted' => [
            'tags' => ['financial_report', 'accounting', 'journal_entry'],
            'related_entities' => ['account']
        ],
        'App\Domains\Accounting\Events\JournalEntryUpdated' => [
            'tags' => ['financial_report', 'accounting', 'journal_entry'],
            'related_entities' => ['account']
        ],
        'App\Domains\Accounting\Events\AccountCreated' => [
            'tags' => ['financial_report', 'accounting', 'chart_of_accounts'],
            'related_entities' => []
        ],
        'App\Domains\Accounting\Events\AccountUpdated' => [
            'tags' => ['financial_report', 'accounting', 'chart_of_accounts'],
            'related_entities' => []
        ],

        // Purchase domain events
        'App\Domains\Purchase\Events\PurchaseInvoiceCreated' => [
            'tags' => ['purchase_report', 'financial_report', 'purchase_invoice'],
            'related_entities' => ['supplier', 'product']
        ],
        'App\Domains\Purchase\Events\PurchaseInvoiceUpdated' => [
            'tags' => ['purchase_report', 'financial_report', 'purchase_invoice'],
            'related_entities' => ['supplier', 'product']
        ],
        'App\Domains\Purchase\Events\SupplierCreated' => [
            'tags' => ['supplier', 'purchase_report'],
            'related_entities' => []
        ],
        'App\Domains\Purchase\Events\SupplierUpdated' => [
            'tags' => ['supplier', 'purchase_report'],
            'related_entities' => []
        ],

        // User management events
        'App\Events\UserCreated' => [
            'tags' => ['user', 'role', 'permission'],
            'related_entities' => []
        ],
        'App\Events\UserUpdated' => [
            'tags' => ['user', 'role', 'permission'],
            'related_entities' => []
        ],
        'App\Events\RoleCreated' => [
            'tags' => ['role', 'permission', 'user'],
            'related_entities' => []
        ],
        'App\Events\RoleUpdated' => [
            'tags' => ['role', 'permission', 'user'],
            'related_entities' => []
        ],
    ];

    public function __construct(MultiLevelCacheManager $cacheManager)
    {
        $this->cacheManager = $cacheManager;
        $this->registerEventListeners();
    }

    /**
     * Register event listeners for cache invalidation
     */
    protected function registerEventListeners(): void
    {
        foreach ($this->invalidationRules as $eventClass => $rules) {
            Event::listen($eventClass, function ($event) use ($rules) {
                $this->handleCacheInvalidation($event, $rules);
            });
        }

        // Listen to model events as fallback
        $this->registerModelEventListeners();
    }

    /**
     * Handle cache invalidation for a specific event
     */
    protected function handleCacheInvalidation($event, array $rules): void
    {
        $entityId = $this->extractEntityId($event);
        $entityType = $this->extractEntityType($event);

        // Invalidate primary tags
        $this->cacheManager->forgetTags($rules['tags']);

        // Invalidate entity-specific cache
        if ($entityId && $entityType) {
            $this->cacheManager->invalidateEntityCache($entityType, $entityId, $rules['tags']);
        }

        // Invalidate related entity caches
        foreach ($rules['related_entities'] as $relatedEntity) {
            $relatedId = $this->extractRelatedEntityId($event, $relatedEntity);
            if ($relatedId) {
                $this->cacheManager->invalidateEntityCache($relatedEntity, $relatedId);
            }
        }

        // Invalidate report caches that might be affected
        $this->invalidateAffectedReports($entityType, $entityId);

        Log::info('Smart cache invalidation completed', [
            'event' => get_class($event),
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'tags_invalidated' => $rules['tags']
        ]);
    }

    /**
     * Register model event listeners as fallback
     */
    protected function registerModelEventListeners(): void
    {
        $models = [
            'App\Models\SalesInvoice' => 'sales_invoice',
            'App\Models\SalesOrder' => 'sales_order',
            'App\Models\Customer' => 'customer',
            'App\Models\Product' => 'product',
            'App\Models\Inventory' => 'inventory',
            'App\Models\JournalEntry' => 'journal_entry',
            'App\Models\PurchaseInvoice' => 'purchase_invoice',
            'App\Models\Supplier' => 'supplier',
            'App\Models\User' => 'user',
            'App\Models\Role' => 'role',
        ];

        foreach ($models as $modelClass => $entityType) {
            Event::listen("eloquent.created: {$modelClass}", function ($model) use ($entityType) {
                $this->handleModelEvent($model, $entityType, 'created');
            });

            Event::listen("eloquent.updated: {$modelClass}", function ($model) use ($entityType) {
                $this->handleModelEvent($model, $entityType, 'updated');
            });

            Event::listen("eloquent.deleted: {$modelClass}", function ($model) use ($entityType) {
                $this->handleModelEvent($model, $entityType, 'deleted');
            });
        }
    }

    /**
     * Handle model events for cache invalidation
     */
    protected function handleModelEvent($model, string $entityType, string $action): void
    {
        // Skip if we already handled this via domain events
        if ($this->isDomainEventTriggered()) {
            return;
        }

        $entityId = $model->getKey();

        // Get invalidation rules for this entity type
        $rules = $this->getInvalidationRulesForEntity($entityType);

        if ($rules) {
            $this->cacheManager->forgetTags($rules['tags']);
            $this->cacheManager->invalidateEntityCache($entityType, $entityId, $rules['tags']);
            $this->invalidateAffectedReports($entityType, $entityId);
        }

        Log::info('Model event cache invalidation', [
            'model' => get_class($model),
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'action' => $action
        ]);
    }

    /**
     * Invalidate report caches that might be affected by entity changes
     */
    protected function invalidateAffectedReports(string $entityType, ?int $entityId): void
    {
        $reportInvalidations = [
            'sales_invoice' => ['sales_summary', 'sales_by_product', 'sales_by_customer', 'sales_trend'],
            'sales_order' => ['sales_summary', 'sales_by_product', 'sales_by_customer'],
            'customer' => ['sales_by_customer', 'customer_report'],
            'product' => ['sales_by_product', 'inventory_valuation', 'inventory_turnover'],
            'inventory' => ['inventory_valuation', 'inventory_movements', 'low_stock'],
            'journal_entry' => ['profit_and_loss', 'balance_sheet', 'cash_flow', 'trial_balance'],
            'purchase_invoice' => ['purchase_report'],
            'supplier' => ['purchase_report'],
        ];

        if (isset($reportInvalidations[$entityType])) {
            foreach ($reportInvalidations[$entityType] as $reportType) {
                $this->cacheManager->forgetTags([$reportType]);
            }
        }
    }

    /**
     * Extract entity ID from event
     */
    protected function extractEntityId($event): ?int
    {
        if (property_exists($event, 'entityId')) {
            return $event->entityId;
        }

        if (property_exists($event, 'id')) {
            return $event->id;
        }

        if (property_exists($event, 'model') && is_object($event->model)) {
            return $event->model->getKey();
        }

        return null;
    }

    /**
     * Extract entity type from event
     */
    protected function extractEntityType($event): ?string
    {
        $eventClass = get_class($event);

        // Extract entity type from event class name
        $parts = explode('\\', $eventClass);
        $eventName = end($parts);

        // Remove "Created", "Updated", "Deleted" suffixes
        $entityName = preg_replace('/(Created|Updated|Deleted)$/', '', $eventName);

        return strtolower($entityName);
    }

    /**
     * Extract related entity ID from event
     */
    protected function extractRelatedEntityId($event, string $relatedEntity): ?int
    {
        if (property_exists($event, $relatedEntity . 'Id')) {
            return $event->{$relatedEntity . 'Id'};
        }

        if (property_exists($event, $relatedEntity . '_id')) {
            return $event->{$relatedEntity . '_id'};
        }

        if (property_exists($event, 'model') && is_object($event->model)) {
            if ($event->model->relationLoaded($relatedEntity)) {
                $relatedModel = $event->model->{$relatedEntity};
                return $relatedModel ? $relatedModel->getKey() : null;
            }
        }

        return null;
    }

    /**
     * Get invalidation rules for entity type
     */
    protected function getInvalidationRulesForEntity(string $entityType): ?array
    {
        $entityRules = [
            'sales_invoice' => [
                'tags' => ['sales_report', 'financial_report', 'sales_invoice'],
                'related_entities' => ['customer', 'product']
            ],
            'sales_order' => [
                'tags' => ['sales_report', 'sales_order'],
                'related_entities' => ['customer', 'product']
            ],
            'customer' => [
                'tags' => ['customer', 'sales_report'],
                'related_entities' => []
            ],
            'product' => [
                'tags' => ['product', 'inventory_report', 'sales_report'],
                'related_entities' => []
            ],
            'inventory' => [
                'tags' => ['inventory_report', 'inventory'],
                'related_entities' => ['product', 'warehouse']
            ],
            'journal_entry' => [
                'tags' => ['financial_report', 'accounting'],
                'related_entities' => ['account']
            ],
            'purchase_invoice' => [
                'tags' => ['purchase_report', 'financial_report'],
                'related_entities' => ['supplier', 'product']
            ],
            'supplier' => [
                'tags' => ['supplier', 'purchase_report'],
                'related_entities' => []
            ],
            'user' => [
                'tags' => ['user', 'role', 'permission'],
                'related_entities' => []
            ],
            'role' => [
                'tags' => ['role', 'permission', 'user'],
                'related_entities' => []
            ],
        ];

        return $entityRules[$entityType] ?? null;
    }

    /**
     * Check if domain event was already triggered
     */
    protected function isDomainEventTriggered(): bool
    {
        // This is a simple check - in practice, you might want to track this more precisely
        return false;
    }

    /**
     * Manually invalidate cache for specific entity
     */
    public function invalidateEntity(string $entityType, ?int $entityId = null): void
    {
        $this->cacheManager->invalidateEntityCache($entityType, $entityId);
    }

    /**
     * Manually invalidate cache for specific tags
     */
    public function invalidateTags(array $tags): void
    {
        $this->cacheManager->forgetTags($tags);
    }

    /**
     * Clear all caches
     */
    public function clearAllCaches(): void
    {
        // This would clear all cache stores
        $this->cacheManager->forgetTags(['*']);
        Log::info('All caches cleared via SmartCacheInvalidationService');
    }

    /**
     * Get cache invalidation statistics
     */
    public function getInvalidationStats(): array
    {
        return [
            'registered_events' => count($this->invalidationRules),
            'cache_manager_stats' => $this->cacheManager->getCacheStats()
        ];
    }
}