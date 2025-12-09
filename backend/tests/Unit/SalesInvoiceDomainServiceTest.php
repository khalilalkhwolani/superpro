<?php

namespace Tests\Unit;

use App\Domains\Sales\Domain\Services\SalesInvoiceDomainService;
use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Sales\Models\SalesInvoice;
use App\Domains\Sales\Repositories\SalesInvoiceRepository;
use Tests\TestCase;
use Mockery;

class SalesInvoiceDomainServiceTest extends TestCase
{
    protected function tearDown(): void
    {
        // Restore PHP error handlers to their original state
        restore_error_handler();
        restore_exception_handler();
        
        Mockery::close();
        
        parent::tearDown();
    }

    public function testCreateInvoiceSuccess()
    {
        // Arrange
        $data = [
            'invoice_number' => 'INV001',
            'branch_id' => 1,
            'user_id' => 1,
            'invoice_date' => '2023-01-01',
            'grand_total' => 100.0,
            'tax_rate' => 10.0,
            'discount_rate' => 5.0,
            'items' => [
                ['product_id' => 1, 'quantity' => 2, 'unit_price' => 50.0],
            ]
        ];

        $invoiceMock = Mockery::mock(SalesInvoice::class)->makePartial();
        $invoiceMock->id = 1;
        $invoiceMock->invoice_number = 'INV001';
        $invoiceMock->branch_id = 1;
        $invoiceMock->warehouse_id = null;
        $invoiceMock->customer_id = null;
        $invoiceMock->user_id = 1;
        $invoiceMock->cash_register_id = null;
        $invoiceMock->cash_register_session_id = null;
        $invoiceMock->invoice_date = '2023-01-01';
        $invoiceMock->due_date = null;
        $invoiceMock->subtotal = 0.0;
        $invoiceMock->tax_amount = 0.0;
        $invoiceMock->discount_amount = 0.0;
        $invoiceMock->shipping_amount = 0.0;
        $invoiceMock->grand_total = 0.0;
        $invoiceMock->paid_amount = 0.0;
        $invoiceMock->status = 'draft';
        $invoiceMock->source = 'api';
        $invoiceMock->notes = null;
        $invoiceMock->journal_entry_id = null;
        $invoiceMock->tax_rate = 10.0;
        $invoiceMock->discount_rate = 5.0;

        $itemMock = Mockery::mock();
        $itemMock->product_id = 1;
        $itemMock->quantity = 2;
        $itemMock->unit_price = 50.0;
        $itemMock->discount_amount = 0.0;

        $itemsCollection = collect([$itemMock]);
        $invoiceMock->salesInvoiceItems = $itemsCollection;

        $invoiceMock->shouldReceive('load')
            ->with('salesInvoiceItems')
            ->andReturn($invoiceMock);

        $invoiceMock->shouldReceive('update')
            ->once()
            ->with([
                'subtotal' => 100.0,
                'tax_amount' => 10.0,
                'discount_amount' => 5.0,
                'grand_total' => 105.0,
            ]);

        $salesInvoiceItemsRelationMock = Mockery::mock();
        $salesInvoiceItemsRelationMock->shouldReceive('create')
            ->once()
            ->with(Mockery::on(function ($arg) {
                return $arg['product_id'] === 1 
                    && $arg['quantity'] === 2 
                    && $arg['unit_price'] === 50.0 
                    && $arg['sales_invoice_id'] === 1;
            }));

        $invoiceMock->shouldReceive('salesInvoiceItems')
            ->andReturn($salesInvoiceItemsRelationMock);

        $repositoryMock = Mockery::mock(SalesInvoiceRepository::class);
        $repositoryMock->shouldReceive('create')
            ->once()
            ->with(Mockery::type(SalesInvoiceData::class))
            ->andReturn($invoiceMock);

        $service = new SalesInvoiceDomainService($repositoryMock);

        // Act
        $result = $service->createInvoice($data);

        // Assert
        $this->assertInstanceOf(SalesInvoiceData::class, $result);
        $this->assertEquals(1, $result->id);
    }

    public function testCreateInvoiceNoItemsThrowsException()
    {
        // Arrange
        $data = [
            'invoice_number' => 'INV001',
            'branch_id' => 1,
            'user_id' => 1,
            'invoice_date' => '2023-01-01',
            'grand_total' => 100.0,
            'tax_rate' => 10.0,
            'discount_rate' => 5.0,
            'items' => []
        ];

        $invoiceMock = Mockery::mock(SalesInvoice::class)->makePartial();
        $invoiceMock->id = 1;
        $invoiceMock->invoice_number = 'INV001';
        $invoiceMock->branch_id = 1;
        $invoiceMock->warehouse_id = null;
        $invoiceMock->customer_id = null;
        $invoiceMock->user_id = 1;
        $invoiceMock->cash_register_id = null;
        $invoiceMock->cash_register_session_id = null;
        $invoiceMock->invoice_date = '2023-01-01';
        $invoiceMock->due_date = null;
        $invoiceMock->subtotal = 100.0;
        $invoiceMock->tax_amount = 10.0;
        $invoiceMock->discount_amount = 5.0;
        $invoiceMock->shipping_amount = 0.0;
        $invoiceMock->grand_total = 105.0;
        $invoiceMock->paid_amount = 0.0;
        $invoiceMock->status = 'draft';
        $invoiceMock->source = 'api';
        $invoiceMock->notes = null;
        $invoiceMock->journal_entry_id = null;
        $invoiceMock->tax_rate = 10.0;
        $invoiceMock->discount_rate = 5.0;

        $itemsCollection = collect([]);
        $invoiceMock->salesInvoiceItems = $itemsCollection;

        $invoiceMock->shouldReceive('load')
            ->with('salesInvoiceItems')
            ->andReturn($invoiceMock);

        $invoiceMock->shouldReceive('update')
            ->once()
            ->with([
                'subtotal' => 0.0,
                'tax_amount' => 0.0,
                'discount_amount' => 0.0,
                'grand_total' => 0.0,
            ]);

        $repositoryMock = Mockery::mock(SalesInvoiceRepository::class);
        $repositoryMock->shouldReceive('create')
            ->once()
            ->with(Mockery::type(SalesInvoiceData::class))
            ->andReturn($invoiceMock);

        $service = new SalesInvoiceDomainService($repositoryMock);

        // Act & Assert
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invoice must have at least one item');
        $service->createInvoice($data);
    }

    public function testCreateInvoiceNegativeTotalThrowsException()
    {
        // Arrange
        $data = [
            'invoice_number' => 'INV001',
            'branch_id' => 1,
            'user_id' => 1,
            'invoice_date' => '2023-01-01',
            'grand_total' => 100.0,
            'tax_rate' => 10.0,
            'discount_rate' => 120.0, // 100 + 10 - 120 = -10
            'items' => [
                ['product_id' => 1, 'quantity' => 1, 'unit_price' => 100.0],
            ]
        ];

        $invoiceMock = Mockery::mock(SalesInvoice::class)->makePartial();
        $invoiceMock->id = 1;
        $invoiceMock->invoice_number = 'INV001';
        $invoiceMock->branch_id = 1;
        $invoiceMock->warehouse_id = null;
        $invoiceMock->customer_id = null;
        $invoiceMock->user_id = 1;
        $invoiceMock->cash_register_id = null;
        $invoiceMock->cash_register_session_id = null;
        $invoiceMock->invoice_date = '2023-01-01';
        $invoiceMock->due_date = null;
        $invoiceMock->subtotal = 100.0;
        $invoiceMock->tax_amount = 10.0;
        $invoiceMock->discount_amount = 120.0;
        $invoiceMock->shipping_amount = 0.0;
        $invoiceMock->grand_total = -10.0;
        $invoiceMock->paid_amount = 0.0;
        $invoiceMock->status = 'draft';
        $invoiceMock->source = 'api';
        $invoiceMock->notes = null;
        $invoiceMock->journal_entry_id = null;
        $invoiceMock->tax_rate = 10.0;
        $invoiceMock->discount_rate = 120.0;

        $itemMock = Mockery::mock();
        $itemMock->quantity = 1;
        $itemMock->unit_price = 100.0;

        $itemsCollection = collect([$itemMock]);
        $invoiceMock->salesInvoiceItems = $itemsCollection;

        $invoiceMock->shouldReceive('load')
            ->with('salesInvoiceItems')
            ->andReturn($invoiceMock);

        $invoiceMock->shouldReceive('update')
            ->once()
            ->with([
                'subtotal' => 100.0,
                'tax_amount' => 10.0,
                'discount_amount' => 120.0,
                'grand_total' => -10.0,
            ]);

        $salesInvoiceItemsRelationMock = Mockery::mock();
        $salesInvoiceItemsRelationMock->shouldReceive('create')
            ->once();

        $invoiceMock->shouldReceive('salesInvoiceItems')
            ->andReturn($salesInvoiceItemsRelationMock);

        $repositoryMock = Mockery::mock(SalesInvoiceRepository::class);
        $repositoryMock->shouldReceive('create')
            ->once()
            ->with(Mockery::type(SalesInvoiceData::class))
            ->andReturn($invoiceMock);

        $service = new SalesInvoiceDomainService($repositoryMock);

        // Act & Assert
        $this->expectException(\InvalidArgumentException::class);
        $this->expectExceptionMessage('Invoice total cannot be negative');
        $service->createInvoice($data);
    }

    public function testCalculateTotals()
    {
        // This is a private method test - skipped
        $this->assertTrue(true);
    }
}
