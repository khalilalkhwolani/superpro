<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class BackupSecurityMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user has backup management permissions
        if (!$request->user() || !$request->user()->can('manage-backups')) {
            Log::warning('Unauthorized backup access attempt', [
                'user_id' => $request->user()?->id,
                'ip' => $request->ip(),
                'user_agent' => $request->userAgent(),
                'url' => $request->fullUrl(),
                'method' => $request->method(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Unauthorized access to backup operations',
                'error' => 'Insufficient permissions'
            ], 403);
        }

        // Log backup operations for audit trail
        Log::info('Backup operation accessed', [
            'user_id' => $request->user()->id,
            'user_name' => $request->user()->name,
            'ip' => $request->ip(),
            'url' => $request->fullUrl(),
            'method' => $request->method(),
            'user_agent' => $request->userAgent(),
        ]);

        // Rate limiting for backup operations
        if ($this->isRateLimited($request)) {
            Log::warning('Backup operation rate limited', [
                'user_id' => $request->user()->id,
                'ip' => $request->ip(),
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Too many backup operations. Please try again later.',
                'error' => 'Rate limited'
            ], 429);
        }

        $response = $next($request);

        // Additional security headers for backup responses
        $response->headers->set('X-Backup-Security', 'enabled');
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-XSS-Protection', '1; mode=block');

        return $response;
    }

    /**
     * Check if the request should be rate limited
     */
    protected function isRateLimited(Request $request): bool
    {
        $key = 'backup_operations:' . $request->user()->id;
        $maxAttempts = config('backup.security.rate_limit', 10); // 10 operations per minute
        $decayMinutes = config('backup.security.rate_limit_decay', 1);

        $attempts = cache()->get($key, 0);

        if ($attempts >= $maxAttempts) {
            return true;
        }

        cache()->put($key, $attempts + 1, now()->addMinutes($decayMinutes));

        return false;
    }
}