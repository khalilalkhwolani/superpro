<?php

namespace App\Domains\Inventory\Listeners;

use App\Domains\Inventory\Events\ProductAdded;
use Illuminate\Support\Facades\Log;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class LogProductCreation implements ShouldQueue
{
    use InteractsWithQueue;

    public $queue = 'inventory'; // Assign to inventory queue

    /**
     * Handle the ProductAdded event.
     */
    public function handle(ProductAdded $event): void
    {
        Log::info('New product created', [
            'product_id' => $event->product->id,
            'product_name' => $event->product->name,
            'sku' => $event->product->sku,
            'category_id' => $event->product->category_id,
            'created_by' => $event->product->created_by,
            'created_at' => $event->product->created_at,
        ]);
    }
}