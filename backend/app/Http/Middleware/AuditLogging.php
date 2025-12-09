<?php

namespace App\Http\Middleware;

use App\Shared\Services\AuditService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class AuditLogging
{
    protected $auditService;

    public function __construct(AuditService $auditService)
    {
        $this->auditService = $auditService;
    }

    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only log for authenticated API requests
        if ($request->is('api/*') && Auth::check()) {
            $this->logRequest($request, $response);
        }

        return $response;
    }

    /**
     * Log the request based on the operation type.
     */
    protected function logRequest(Request $request, Response $response): void
    {
        $method = $request->method();
        $path = $request->path();
        $user = Auth::user();

        // Define sensitive operations that should be logged
        $sensitiveOperations = [
            'POST' => ['create', 'store', 'update', 'delete', 'destroy'],
            'PUT' => ['update'],
            'PATCH' => ['update'],
            'DELETE' => ['delete', 'destroy'],
        ];

        $shouldLog = false;
        $action = 'access';

        // Check if it's a sensitive operation
        if (isset($sensitiveOperations[$method])) {
            foreach ($sensitiveOperations[$method] as $operation) {
                if (str_contains($path, $operation) || str_contains($request->route()?->getName() ?? '', $operation)) {
                    $shouldLog = true;
                    $action = $operation;
                    break;
                }
            }
        }

        // Log specific domain operations
        $domainPatterns = [
            'sales' => 'sales_operation',
            'inventory' => 'inventory_operation',
            'accounting' => 'accounting_operation',
            'purchasing' => 'purchasing_operation',
            'humanresources' => 'hr_operation',
        ];

        foreach ($domainPatterns as $domain => $actionType) {
            if (str_contains($path, $domain)) {
                $shouldLog = true;
                $action = $actionType;
                break;
            }
        }

        // Always log failed operations (4xx, 5xx)
        if ($response->getStatusCode() >= 400) {
            $shouldLog = true;
            $action = 'failed_operation';
        }

        if ($shouldLog) {
            $this->auditService->log(
                $action,
                null,
                null,
                null,
                "API {$method} {$path} - Status: {$response->getStatusCode()}",
                [
                    'method' => $method,
                    'path' => $path,
                    'status_code' => $response->getStatusCode(),
                    'user_agent' => $request->userAgent(),
                    'ip_address' => $request->ip(),
                    'request_data' => $this->sanitizeRequestData($request),
                ]
            );
        }
    }

    /**
     * Sanitize request data for logging (remove sensitive information).
     */
    protected function sanitizeRequestData(Request $request): array
    {
        $data = $request->all();

        // Remove sensitive fields
        $sensitiveFields = ['password', 'password_confirmation', 'token', 'api_key', 'secret'];

        foreach ($sensitiveFields as $field) {
            if (isset($data[$field])) {
                $data[$field] = '[REDACTED]';
            }
        }

        return $data;
    }
}
