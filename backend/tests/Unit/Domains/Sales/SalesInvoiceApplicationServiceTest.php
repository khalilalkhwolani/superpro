<?php

namespace Tests\Unit\Domains\Sales;

use App\Domains\Sales\Application\SalesInvoiceApplicationService;
use App\Domains\Sales\Domain\Services\SalesInvoiceDomainService;
use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Sales\Events\SalesInvoiceCreated;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Event;
use Mockery;
use Tests\TestCase;

class SalesInvoiceApplicationServiceTest extends TestCase
{
    private SalesInvoiceApplicationService $service;
    private SalesInvoiceDomainService $domainService;

    protected function setUp(): void
    {
        parent::setUp();

        $this->domainService = Mockery::mock(SalesInvoiceDomainService::class);
        $this->service = new SalesInvoiceApplicationService($this->domainService);
    }

    protected function tearDown(): void
    {
        Mockery::close();
        parent::tearDown();
    }

    public function testCreateSalesInvoiceSuccessfully()
    {
        // Arrange
        $invoiceData = [
            'invoice_number' => 'INV-001',
            'branch_id' => 1,
            'user_id' => 1,
            'grand_total' => 100.00,
            'items' => [
                ['product_id' => 1, 'quantity' => 2, 'unit_price' => 50.00]
            ]
        ];

        $expectedInvoiceData = new SalesInvoiceData($invoiceData);
        $expectedInvoiceData->id = 1;

        $this->domainService
            ->shouldReceive('createInvoice')
            ->once()
            ->with($invoiceData)
            ->andReturn($expectedInvoiceData);

        Event::shouldReceive('dispatch')
            ->once()
            ->with(Mockery::on(function ($event) use ($expectedInvoiceData) {
                return $event instanceof SalesInvoiceCreated &&
                       $event->invoiceData->id === $expectedInvoiceData->id;
            }));

        DB::shouldReceive('transaction')
            ->once()
            ->andReturnUsing(function ($callback) {
                return $callback();
            });

        // Act
        $result = $this->service->createSalesInvoice($invoiceData);

        // Assert
        $this->assertInstanceOf(SalesInvoiceData::class, $result);
        $this->assertEquals(1, $result->id);
        $this->assertEquals('INV-001', $result->invoice_number);
    }

    public function testCreateSalesInvoiceHandlesDomainServiceException()
    {
        // Arrange
        $invoiceData = [
            'invoice_number' => 'INV-001',
            'branch_id' => 1,
            'user_id' => 1,
            'grand_total' => 100.00,
            'items' => []
        ];

        $this->domainService
            ->shouldReceive('createInvoice')
            ->once()
            ->with($invoiceData)
            ->andThrow(new \InvalidArgumentException('Invoice must have at least one item'));

        DB::shouldReceive('transaction')
            ->once()
            ->andReturnUsing(function ($callback) {
                return $callback();
            });

        Event::shouldReceive('dispatch')->never();

        // Act & Assert
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invoice must have at least one item');

        $this->service->createSalesInvoice($invoiceData);
    }

    public function testCreateSalesInvoiceRunsInTransaction()
    {
        // Arrange
        $invoiceData = [
            'invoice_number' => 'INV-001',
            'branch_id' => 1,
            'user_id' => 1,
            'grand_total' => 100.00,
            'items' => [
                ['product_id' => 1, 'quantity' => 1, 'unit_price' => 100.00]
            ]
        ];

        $expectedInvoiceData = new SalesInvoiceData($invoiceData);
        $expectedInvoiceData->id = 1;

        $this->domainService
            ->shouldReceive('createInvoice')
            ->once()
            ->andReturn($expectedInvoiceData);

        Event::shouldReceive('dispatch')->once();

        $transactionExecuted = false;
        DB::shouldReceive('transaction')
            ->once()
            ->andReturnUsing(function ($callback) use (&$transactionExecuted) {
                $transactionExecuted = true;
                return $callback();
            });

        // Act
        $this->service->createSalesInvoice($invoiceData);

        // Assert
        $this->assertTrue($transactionExecuted);
    }
}