<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class ApiRateLimit
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $ipKey = 'api:ip:' . $request->ip();
        $userKey = null;
        $endpointKey = null;
        $user = auth()->user();

        // Get rate limits based on endpoint and user type
        $limits = $this->getRateLimits($request, $user);

        // User-based rate limiting for authenticated users
        if ($user) {
            $userKey = 'api:user:' . $user->id;

            if (RateLimiter::tooManyAttempts($userKey, $limits['user_limit'])) {
                return $this->rateLimitResponse($userKey, $limits['user_limit'], 'User rate limit exceeded');
            }
        }

        // IP-based rate limiting (always applied)
        if (RateLimiter::tooManyAttempts($ipKey, $limits['ip_limit'])) {
            return $this->rateLimitResponse($ipKey, $limits['ip_limit'], 'IP rate limit exceeded');
        }

        // Endpoint-specific rate limiting for sensitive operations
        if ($limits['endpoint_limit']) {
            $endpointKey = 'api:endpoint:' . $request->path() . ':' . $request->ip();
            if (RateLimiter::tooManyAttempts($endpointKey, $limits['endpoint_limit'])) {
                return $this->rateLimitResponse($endpointKey, $limits['endpoint_limit'], 'Endpoint rate limit exceeded');
            }
        }

        // Check for suspicious patterns that might indicate abuse
        if ($this->isSuspiciousRequest($request)) {
            $suspiciousKey = 'api:suspicious:' . $request->ip();
            $suspiciousLimit = 5; // Very low limit for suspicious requests

            if (RateLimiter::tooManyAttempts($suspiciousKey, $suspiciousLimit)) {
                // Log security incident
                \Illuminate\Support\Facades\Log::warning('Suspicious request pattern detected', [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'url' => $request->fullUrl(),
                    'method' => $request->method(),
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Suspicious activity detected. Access temporarily blocked.',
                    'error' => 'Security violation'
                ], 429);
            }

            RateLimiter::hit($suspiciousKey, 300); // 5 minute window
        }

        // Hit the rate limiters
        RateLimiter::hit($ipKey, $limits['window']);
        if ($userKey) {
            RateLimiter::hit($userKey, $limits['window']);
        }
        if ($endpointKey) {
            RateLimiter::hit($endpointKey, $limits['window']);
        }

        $response = $next($request);

        // Add rate limit headers to successful responses
        $this->addRateLimitHeaders($response, $ipKey, $limits['ip_limit'], $userKey, $limits['user_limit'], $endpointKey, $limits['endpoint_limit']);

        return $response;
    }

    /**
     * Create a rate limit exceeded response.
     */
    protected function rateLimitResponse(string $key, int $limit, string $message): Response
    {
        return response()->json([
            'success' => false,
            'message' => $message . '. Please try again later.',
            'error' => 'Too many requests',
            'retry_after' => RateLimiter::availableIn($key)
        ], 429, [
            'Retry-After' => RateLimiter::availableIn($key),
            'X-RateLimit-Limit' => $limit,
            'X-RateLimit-Remaining' => 0,
            'X-RateLimit-Reset' => now()->addSeconds(RateLimiter::availableIn($key))->timestamp
        ]);
    }

    /**
     * Get rate limits based on request and user.
     */
    protected function getRateLimits(Request $request, $user): array
    {
        $path = $request->path();
        $method = $request->method();

        // Base limits
        $limits = [
            'ip_limit' => 100,
            'user_limit' => 200,
            'endpoint_limit' => null,
            'window' => 60, // 1 minute
        ];

        // Adjust limits based on user role
        if ($user) {
            if ($user->hasRole('admin')) {
                $limits['user_limit'] = 1000;
            } elseif ($user->hasRole('manager')) {
                $limits['user_limit'] = 500;
            }
        }

        // Special limits for sensitive endpoints
        if ($this->isSensitiveEndpoint($path, $method)) {
            $limits['endpoint_limit'] = 10; // Very restrictive for sensitive operations
            $limits['ip_limit'] = 20;
            $limits['user_limit'] = $user ? ($user->hasRole('admin') ? 50 : 20) : 10;
        }

        // Higher limits for read-only operations
        if ($method === 'GET') {
            $limits['ip_limit'] = 200;
            $limits['user_limit'] = $user ? ($user->hasRole('admin') ? 2000 : 1000) : 500;
        }

        return $limits;
    }

    /**
     * Check if the endpoint is sensitive and needs stricter rate limiting.
     */
    protected function isSensitiveEndpoint(string $path, string $method): bool
    {
        $sensitivePatterns = [
            'api/auth/login',
            'api/auth/register',
            'api/users',
            'api/roles',
            'api/permissions',
            'api/settings',
            'api/admin',
        ];

        // Check if path matches sensitive patterns
        foreach ($sensitivePatterns as $pattern) {
            if (str_contains($path, $pattern)) {
                return true;
            }
        }

        // POST/PUT/DELETE operations on most endpoints are considered sensitive
        return in_array($method, ['POST', 'PUT', 'DELETE']);
    }

    /**
     * Check if the request shows suspicious patterns.
     */
    protected function isSuspiciousRequest(Request $request): bool
    {
        // Check for rapid successive requests (potential DoS)
        $userAgent = $request->userAgent();
        if (!$userAgent || strlen($userAgent) < 10) {
            return true;
        }

        // Check for unusual headers
        if ($request->hasHeader('X-Forwarded-For') && count($request->header('X-Forwarded-For', [], false)) > 1) {
            return true;
        }

        // Check for suspicious query parameters
        $queryParams = $request->query();
        $suspiciousParams = ['exec', 'eval', 'system', 'cmd', 'shell', 'bash', 'powershell'];

        foreach ($queryParams as $key => $value) {
            if (in_array(strtolower($key), $suspiciousParams)) {
                return true;
            }
            if (is_string($value) && preg_match('/[;&|`$()]/', $value)) {
                return true;
            }
        }

        return false;
    }

    /**
     * Add rate limit headers to the response.
     */
    protected function addRateLimitHeaders(Response $response, string $ipKey, int $ipLimit, ?string $userKey, ?int $userLimit, ?string $endpointKey, ?int $endpointLimit): void
    {
        // IP-based headers
        $response->headers->set('X-RateLimit-IP-Limit', $ipLimit);
        $response->headers->set('X-RateLimit-IP-Remaining', RateLimiter::remaining($ipKey, $ipLimit));
        $response->headers->set('X-RateLimit-IP-Reset', now()->addSeconds(RateLimiter::availableIn($ipKey))->timestamp);

        // User-based headers if applicable
        if ($userKey && $userLimit) {
            $response->headers->set('X-RateLimit-User-Limit', $userLimit);
            $response->headers->set('X-RateLimit-User-Remaining', RateLimiter::remaining($userKey, $userLimit));
            $response->headers->set('X-RateLimit-User-Reset', now()->addSeconds(RateLimiter::availableIn($userKey))->timestamp);
        }

        // Endpoint-based headers if applicable
        if ($endpointKey && $endpointLimit) {
            $response->headers->set('X-RateLimit-Endpoint-Limit', $endpointLimit);
            $response->headers->set('X-RateLimit-Endpoint-Remaining', RateLimiter::remaining($endpointKey, $endpointLimit));
            $response->headers->set('X-RateLimit-Endpoint-Reset', now()->addSeconds(RateLimiter::availableIn($endpointKey))->timestamp);
        }
    }
}