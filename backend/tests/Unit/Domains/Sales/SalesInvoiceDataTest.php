<?php

namespace Tests\Unit\Domains\Sales;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Sales\Models\SalesInvoice;
use Illuminate\Database\Eloquent\Collection;
use Mockery;
use Tests\TestCase;

class SalesInvoiceDataTest extends TestCase
{
    public function testConstructWithValidData()
    {
        // Arrange
        $data = [
            'id' => 1,
            'invoice_number' => 'INV-001',
            'branch_id' => 1,
            'warehouse_id' => 2,
            'customer_id' => 3,
            'user_id' => 4,
            'cash_register_id' => 5,
            'cash_register_session_id' => 6,
            'invoice_date' => '2023-01-01',
            'due_date' => '2023-01-31',
            'subtotal' => 100.00,
            'tax_amount' => 10.00,
            'discount_amount' => 5.00,
            'shipping_amount' => 2.00,
            'grand_total' => 107.00,
            'paid_amount' => 50.00,
            'status' => 'confirmed',
            'source' => 'api',
            'notes' => 'Test invoice',
            'journal_entry_id' => 7,
            'items' => [
                ['product_id' => 1, 'quantity' => 2, 'unit_price' => 50.00]
            ]
        ];

        // Act
        $invoiceData = new SalesInvoiceData($data);

        // Assert
        $this->assertEquals(1, $invoiceData->id);
        $this->assertEquals('INV-001', $invoiceData->invoice_number);
        $this->assertEquals(1, $invoiceData->branch_id);
        $this->assertEquals(2, $invoiceData->warehouse_id);
        $this->assertEquals(3, $invoiceData->customer_id);
        $this->assertEquals(4, $invoiceData->user_id);
        $this->assertEquals(5, $invoiceData->cash_register_id);
        $this->assertEquals(6, $invoiceData->cash_register_session_id);
        $this->assertEquals('2023-01-01', $invoiceData->invoice_date);
        $this->assertEquals('2023-01-31', $invoiceData->due_date);
        $this->assertEquals(100.00, $invoiceData->subtotal);
        $this->assertEquals(10.00, $invoiceData->tax_amount);
        $this->assertEquals(5.00, $invoiceData->discount_amount);
        $this->assertEquals(2.00, $invoiceData->shipping_amount);
        $this->assertEquals(107.00, $invoiceData->grand_total);
        $this->assertEquals(50.00, $invoiceData->paid_amount);
        $this->assertEquals('confirmed', $invoiceData->status);
        $this->assertEquals('api', $invoiceData->source);
        $this->assertEquals('Test invoice', $invoiceData->notes);
        $this->assertEquals(7, $invoiceData->journal_entry_id);
        $this->assertEquals([['product_id' => 1, 'quantity' => 2, 'unit_price' => 50.00]], $invoiceData->items);
    }

    public function testConstructWithDefaultValues()
    {
        // Arrange
        $data = [
            'invoice_number' => 'INV-001',
            'branch_id' => 1,
            'user_id' => 1,
            'grand_total' => 100.00
        ];

        // Act
        $invoiceData = new SalesInvoiceData($data);

        // Assert
        $this->assertNull($invoiceData->id);
        $this->assertEquals('INV-001', $invoiceData->invoice_number);
        $this->assertEquals(1, $invoiceData->branch_id);
        $this->assertNull($invoiceData->warehouse_id);
        $this->assertNull($invoiceData->customer_id);
        $this->assertEquals(1, $invoiceData->user_id);
        $this->assertNull($invoiceData->cash_register_id);
        $this->assertNull($invoiceData->cash_register_session_id);
        $this->assertNull($invoiceData->due_date);
        $this->assertEquals(0.0, $invoiceData->subtotal);
        $this->assertEquals(0.0, $invoiceData->tax_amount);
        $this->assertEquals(0.0, $invoiceData->discount_amount);
        $this->assertEquals(0.0, $invoiceData->shipping_amount);
        $this->assertEquals(100.00, $invoiceData->grand_total);
        $this->assertEquals(0, $invoiceData->paid_amount);
        $this->assertEquals('draft', $invoiceData->status);
        $this->assertEquals('api', $invoiceData->source);
        $this->assertNull($invoiceData->notes);
        $this->assertNull($invoiceData->journal_entry_id);
        $this->assertEquals([], $invoiceData->items);
    }

    public function testToArrayReturnsCorrectStructure()
    {
        // Arrange
        $data = [
            'id' => 1,
            'invoice_number' => 'INV-001',
            'branch_id' => 1,
            'user_id' => 1,
            'grand_total' => 100.00,
            'items' => [['product_id' => 1, 'quantity' => 1, 'unit_price' => 100.00]]
        ];
        $invoiceData = new SalesInvoiceData($data);

        // Act
        $array = $invoiceData->toArray();

        // Assert
        $this->assertIsArray($array);
        $this->assertEquals(1, $array['id']);
        $this->assertEquals('INV-001', $array['invoice_number']);
        $this->assertEquals(1, $array['branch_id']);
        $this->assertEquals(1, $array['user_id']);
        $this->assertEquals(100.00, $array['grand_total']);
        $this->assertEquals([['product_id' => 1, 'quantity' => 1, 'unit_price' => 100.00]], $array['items']);
    }

    public function testFromModelCreatesDataFromModel()
    {
        // Arrange
        $model = Mockery::mock(SalesInvoice::class)->makePartial()->shouldIgnoreMissing();
        $model->id = 1;
        $model->invoice_number = 'INV-001';
        $model->branch_id = 1;
        $model->warehouse_id = 2;
        $model->customer_id = 3;
        $model->user_id = 4;
        $model->cash_register_id = 5;
        $model->cash_register_session_id = 6;
        $model->invoice_date = '2023-01-01';
        $model->due_date = '2023-01-31';
        $model->subtotal = 100.00;
        $model->tax_amount = 10.00;
        $model->discount_amount = 5.00;
        $model->shipping_amount = 2.00;
        $model->grand_total = 107.00;
        $model->paid_amount = 50.00;
        $model->status = 'confirmed';
        $model->source = 'api';
        $model->notes = 'Test invoice';
        $model->journal_entry_id = 7;

        $item1 = (object)[
            'product_id' => 1,
            'quantity' => 2,
            'unit_price' => 50.00,
            'discount_amount' => 0
        ];
        $model->salesInvoiceItems = new Collection([$item1]);

        // Act
        $invoiceData = SalesInvoiceData::fromModel($model);

        // Assert
        $this->assertInstanceOf(SalesInvoiceData::class, $invoiceData);
        $this->assertEquals(1, $invoiceData->id);
        $this->assertEquals('INV-001', $invoiceData->invoice_number);
        $this->assertEquals(1, $invoiceData->branch_id);
        $this->assertEquals(2, $invoiceData->warehouse_id);
        $this->assertEquals(3, $invoiceData->customer_id);
        $this->assertEquals(4, $invoiceData->user_id);
        $this->assertEquals(5, $invoiceData->cash_register_id);
        $this->assertEquals(6, $invoiceData->cash_register_session_id);
        $this->assertEquals('2023-01-01', $invoiceData->invoice_date);
        $this->assertEquals('2023-01-31', $invoiceData->due_date);
        $this->assertEquals(100.00, $invoiceData->subtotal);
        $this->assertEquals(10.00, $invoiceData->tax_amount);
        $this->assertEquals(5.00, $invoiceData->discount_amount);
        $this->assertEquals(2.00, $invoiceData->shipping_amount);
        $this->assertEquals(107.00, $invoiceData->grand_total);
        $this->assertEquals(50.00, $invoiceData->paid_amount);
        $this->assertEquals('confirmed', $invoiceData->status);
        $this->assertEquals('api', $invoiceData->source);
        $this->assertEquals('Test invoice', $invoiceData->notes);
        $this->assertEquals(7, $invoiceData->journal_entry_id);
        $this->assertEquals([
            [
                'product_id' => 1,
                'quantity' => 2,
                'unit_price' => 50.00,
                'discount_amount' => 0
            ]
        ], $invoiceData->items);
    }

    public function testDataIntegrityWithLargeNumbers()
    {
        // Arrange
        $data = [
            'invoice_number' => 'INV-LARGE',
            'branch_id' => 1,
            'user_id' => 1,
            'grand_total' => 999999.99,
            'subtotal' => 909090.90,
            'tax_amount' => 90909.09,
            'discount_amount' => 0.00,
            'paid_amount' => 999999.99
        ];

        // Act
        $invoiceData = new SalesInvoiceData($data);

        // Assert
        $this->assertEquals(999999.99, $invoiceData->grand_total);
        $this->assertEquals(909090.90, $invoiceData->subtotal);
        $this->assertEquals(90909.09, $invoiceData->tax_amount);
        $this->assertEquals(0.00, $invoiceData->discount_amount);
        $this->assertEquals(999999.99, $invoiceData->paid_amount);
    }
}