<?php

namespace App\Exceptions;

use Exception;
use Illuminate\Http\Request;
use App\Services\LoggerService;

class InsufficientStockException extends Exception
{
    protected $productId;
    protected $requestedQuantity;
    protected $availableQuantity;
    protected $warehouseId;

    public function __construct(
        $message = "",
        $productId = null,
        $requestedQuantity = null,
        $availableQuantity = null,
        $warehouseId = null,
        $code = 0,
        Exception $previous = null
    ) {
        $this->productId = $productId;
        $this->requestedQuantity = $requestedQuantity;
        $this->availableQuantity = $availableQuantity;
        $this->warehouseId = $warehouseId;

        $defaultMessage = "Insufficient stock for product";
        if ($productId) {
            $defaultMessage .= " ID: {$productId}";
        }
        if ($requestedQuantity !== null && $availableQuantity !== null) {
            $defaultMessage .= ". Requested: {$requestedQuantity}, Available: {$availableQuantity}";
        }

        parent::__construct($message ?: $defaultMessage, $code, $previous);
    }

    /**
     * Get the product ID
     */
    public function getProductId()
    {
        return $this->productId;
    }

    /**
     * Get the requested quantity
     */
    public function getRequestedQuantity()
    {
        return $this->requestedQuantity;
    }

    /**
     * Get the available quantity
     */
    public function getAvailableQuantity()
    {
        return $this->availableQuantity;
    }

    /**
     * Get the warehouse ID
     */
    public function getWarehouseId()
    {
        return $this->warehouseId;
    }

    /**
     * Log this exception with context
     */
    public function log(Request $request = null): void
    {
        $logger = app(LoggerService::class);

        $context = [
            'product_id' => $this->productId,
            'requested_quantity' => $this->requestedQuantity,
            'available_quantity' => $this->availableQuantity,
            'warehouse_id' => $this->warehouseId,
            'type' => 'insufficient_stock',
        ];

        $logger->logBusinessError('insufficient_stock_check', $this->getMessage(), $context, $request);
    }

    /**
     * Convert to array for API responses
     */
    public function toArray(): array
    {
        return [
            'error' => 'insufficient_stock',
            'message' => $this->getMessage(),
            'product_id' => $this->productId,
            'requested_quantity' => $this->requestedQuantity,
            'available_quantity' => $this->availableQuantity,
            'warehouse_id' => $this->warehouseId,
        ];
    }
}
