<?php

namespace App\Domains\Inventory\Exceptions;

use Exception;
use Illuminate\Http\Request;
use App\Services\LoggerService;

class InventoryException extends Exception
{
    protected $context;
    protected $operation;

    public function __construct(
        $message = "",
        $operation = null,
        array $context = [],
        $code = 0,
        Exception $previous = null
    ) {
        $this->operation = $operation;
        $this->context = $context;

        parent::__construct($message, $code, $previous);
    }

    /**
     * Get the operation that caused the exception
     */
    public function getOperation()
    {
        return $this->operation;
    }

    /**
     * Get additional context
     */
    public function getContext(): array
    {
        return $this->context;
    }

    /**
     * Log this exception with context
     */
    public function log(Request $request = null): void
    {
        $logger = app(LoggerService::class);

        $context = array_merge($this->context, [
            'operation' => $this->operation,
            'domain' => 'inventory',
            'type' => 'inventory_error',
        ]);

        $logger->logBusinessError(
            $this->operation ?: 'inventory_operation',
            $this->getMessage(),
            $context,
            $request
        );
    }

    /**
     * Convert to array for API responses
     */
    public function toArray(): array
    {
        return [
            'error' => 'inventory_error',
            'message' => $this->getMessage(),
            'operation' => $this->operation,
            'context' => $this->sanitizeContextForResponse($this->context),
        ];
    }

    /**
     * Sanitize context for API responses (remove sensitive data)
     */
    private function sanitizeContextForResponse(array $context): array
    {
        $sensitiveKeys = ['password', 'token', 'api_key', 'secret'];

        $sanitized = [];
        foreach ($context as $key => $value) {
            if (in_array(strtolower($key), $sensitiveKeys)) {
                $sanitized[$key] = '[REDACTED]';
            } else {
                $sanitized[$key] = $value;
            }
        }

        return $sanitized;
    }

    /**
     * Create an exception for stock adjustment errors
     */
    public static function stockAdjustmentError($message, array $context = []): self
    {
        return new self($message, 'stock_adjustment', $context);
    }

    /**
     * Create an exception for stocktake errors
     */
    public static function stocktakeError($message, array $context = []): self
    {
        return new self($message, 'stocktake', $context);
    }

    /**
     * Create an exception for product errors
     */
    public static function productError($message, array $context = []): self
    {
        return new self($message, 'product_management', $context);
    }

    /**
     * Create an exception for warehouse errors
     */
    public static function warehouseError($message, array $context = []): self
    {
        return new self($message, 'warehouse_management', $context);
    }
}