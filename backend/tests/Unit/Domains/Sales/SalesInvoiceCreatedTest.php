<?php

namespace Tests\Unit\Domains\Sales;

use App\Domains\Sales\DTOs\SalesInvoiceData;
use App\Domains\Sales\Events\SalesInvoiceCreated;
use App\Shared\Contracts\IDomainEvent;
use Tests\TestCase;

class SalesInvoiceCreatedTest extends TestCase
{
    private SalesInvoiceData $invoiceData;
    private SalesInvoiceCreated $event;

    protected function setUp(): void
    {
        parent::setUp();

        $this->invoiceData = new SalesInvoiceData([
            'id' => 1,
            'invoice_number' => 'INV-001',
            'branch_id' => 1,
            'user_id' => 1,
            'grand_total' => 100.00,
            'items' => [
                ['product_id' => 1, 'quantity' => 1, 'unit_price' => 100.00]
            ]
        ]);

        $this->event = new SalesInvoiceCreated($this->invoiceData);
    }

    public function testImplementsDomainEventInterface()
    {
        $this->assertInstanceOf(IDomainEvent::class, $this->event);
    }

    public function testGetAggregateIdReturnsInvoiceId()
    {
        $this->assertEquals('1', $this->event->getAggregateId());
    }

    public function testGetEventNameReturnsCorrectName()
    {
        $this->assertEquals('sales_invoice_created', $this->event->getEventName());
    }

    public function testGetOccurredOnReturnsDateTimeImmutable()
    {
        $occurredOn = $this->event->getOccurredOn();
        $this->assertInstanceOf(\DateTimeImmutable::class, $occurredOn);
        $this->assertGreaterThanOrEqual(now()->subSeconds(5), $occurredOn);
        $this->assertLessThanOrEqual(now()->addSeconds(5), $occurredOn);
    }

    public function testToArrayReturnsCorrectStructure()
    {
        $array = $this->event->toArray();

        $this->assertIsArray($array);
        $this->assertArrayHasKey('invoice_data', $array);
        $this->assertArrayHasKey('occurred_at', $array);

        $this->assertIsArray($array['invoice_data']);
        $this->assertEquals(1, $array['invoice_data']['id']);
        $this->assertEquals('INV-001', $array['invoice_data']['invoice_number']);
        $this->assertEquals(1, $array['invoice_data']['branch_id']);
        $this->assertEquals(1, $array['invoice_data']['user_id']);
        $this->assertEquals(100.00, $array['invoice_data']['grand_total']);

        $this->assertIsString($array['occurred_at']);
        $this->assertMatchesRegularExpression('/\d{4}-\d{2}-\d{2} \d{2}:\d{2}:\d{2}/', $array['occurred_at']);
    }

    public function testEventContainsInvoiceData()
    {
        $this->assertSame($this->invoiceData, $this->event->invoiceData);
    }

    public function testEventDataIntegrity()
    {
        $array = $this->event->toArray();
        $reconstructedData = $array['invoice_data'];

        $this->assertEquals($this->invoiceData->id, $reconstructedData['id']);
        $this->assertEquals($this->invoiceData->invoice_number, $reconstructedData['invoice_number']);
        $this->assertEquals($this->invoiceData->branch_id, $reconstructedData['branch_id']);
        $this->assertEquals($this->invoiceData->user_id, $reconstructedData['user_id']);
        $this->assertEquals($this->invoiceData->grand_total, $reconstructedData['grand_total']);
        $this->assertEquals($this->invoiceData->items, $reconstructedData['items']);
    }

    public function testEventSerialization()
    {
        $array = $this->event->toArray();
        $json = json_encode($array);

        $this->assertJson($json);

        $decoded = json_decode($json, true);
        $this->assertEquals($array, $decoded);
    }

    public function testEventWithNullId()
    {
        $invoiceData = new SalesInvoiceData([
            'invoice_number' => 'INV-NEW',
            'branch_id' => 1,
            'user_id' => 1,
            'grand_total' => 50.00
        ]);

        $event = new SalesInvoiceCreated($invoiceData);

        $this->assertNull($event->invoiceData->id);
        $this->assertEquals('', $event->getAggregateId()); // string cast of null
    }
}