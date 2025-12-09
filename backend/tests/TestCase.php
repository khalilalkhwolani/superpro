<?php

namespace Tests;

use Illuminate\Foundation\Testing\TestCase as BaseTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Traits\HasDomainFactory;

abstract class TestCase extends BaseTestCase
{
    use RefreshDatabase, HasDomainFactory;

    /**
     * Creates the application.
     */
    public function createApplication()
    {
        $app = require __DIR__.'/../bootstrap/app.php';

        $app->make(\Illuminate\Contracts\Console\Kernel::class)->bootstrap();

        return $app;
    }

    protected function setUp(): void
    {
        parent::setUp();

        // Additional setup can be added here if needed
    }

    protected function tearDown(): void
    {
        // Clean up after each test
        parent::tearDown();
    }
}
