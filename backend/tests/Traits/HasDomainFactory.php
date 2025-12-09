<?php

namespace Tests\Traits;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * Trait HasDomainFactory
 *
 * Provides automatic discovery of domain factories for testing.
 */
trait HasDomainFactory
{
    /**
     * Get the factory for a given domain.
     *
     * @param string $domain The domain name (e.g., 'Sales', 'Inventory')
     * @return Factory|null The factory instance or null if not found
     */
    protected function getDomainFactory(string $domain): ?Factory
    {
        $factoryClass = "Database\\Factories\\Domains\\{$domain}\\{$domain}Factory";

        if (class_exists($factoryClass)) {
            return $factoryClass::new();
        }

        return null;
    }
}