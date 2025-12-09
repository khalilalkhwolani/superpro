<?php

namespace App\Domains\Inventory\Commands;

use App\Domains\Inventory\Models\Product;
use App\Domains\Inventory\Repositories\ProductRepositoryInterface;
use App\Domains\Inventory\Events\ProductAdded;
use App\Shared\Infrastructure\BaseCommand;
use App\Shared\Contracts\IEventDispatcher;

class CreateProductHandler
{
    private ProductRepositoryInterface $productRepository;
    private IEventDispatcher $eventDispatcher;

    public function __construct(
        ProductRepositoryInterface $productRepository,
        IEventDispatcher $eventDispatcher
    ) {
        $this->productRepository = $productRepository;
        $this->eventDispatcher = $eventDispatcher;
    }

    public function handle(CreateProductCommand $command): int
    {
        // Create the product
        $product = $this->productRepository->create($command->productData);

        // Fire domain event
        $event = new ProductAdded($product);
        $this->eventDispatcher->dispatch($event);

        return $product->id;
    }
}