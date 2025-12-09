<?php

namespace App\Http\Middleware;

use App\Services\AuditService;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class LoginThrottle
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
        // Only apply to login routes
        if (!$this->isLoginRoute($request)) {
            return $next($request);
        }

        $ipKey = 'login:ip:' . $request->ip();
        $usernameKey = null;

        // Get username/email from request for user-specific throttling
        $username = $request->input('username') ?? $request->input('email');
        if ($username) {
            $usernameKey = 'login:username:' . md5(strtolower($username));
        }

        // IP-based throttling: 5 attempts per minute
        if (RateLimiter::tooManyAttempts($ipKey, 5)) {
            $this->auditService->logFailedLogin($username ?? 'unknown', 'IP blocked due to too many login attempts');
            return $this->throttleResponse($ipKey, 'Too many login attempts from your IP. Please try again later.');
        }

        // Username-based throttling: 3 attempts per 5 minutes
        if ($usernameKey && RateLimiter::tooManyAttempts($usernameKey, 3)) {
            $this->auditService->logFailedLogin($username, 'Username blocked due to too many failed login attempts');
            return $this->throttleResponse($usernameKey, 'Too many failed login attempts for this account. Please try again later.');
        }

        $response = $next($request);

        // Check if login failed (401 status)
        if ($response->getStatusCode() === 401) {
            // Hit the rate limiters on failed login
            RateLimiter::hit($ipKey, 60); // 1 minute window
            if ($usernameKey) {
                RateLimiter::hit($usernameKey, 300); // 5 minute window
            }

            // Log failed login attempt
            $this->auditService->logFailedLogin($username ?? 'unknown', 'Login failed');
        } else {
            // Clear rate limiters on successful login
            RateLimiter::clear($ipKey);
            if ($usernameKey) {
                RateLimiter::clear($usernameKey);
            }
        }

        return $response;
    }

    /**
     * Check if the current route is a login route.
     */
    protected function isLoginRoute(Request $request): bool
    {
        $path = $request->path();
        $method = $request->method();

        return ($method === 'POST' && str_contains($path, 'login')) ||
               ($method === 'POST' && str_contains($path, 'authenticate'));
    }

    /**
     * Create a throttle response.
     */
    protected function throttleResponse(string $key, string $message): Response
    {
        $retryAfter = RateLimiter::availableIn($key);

        return response()->json([
            'success' => false,
            'message' => $message,
            'error' => 'Too many requests',
            'retry_after' => $retryAfter
        ], 429, [
            'Retry-After' => $retryAfter,
            'X-RateLimit-Reset' => now()->addSeconds($retryAfter)->timestamp
        ]);
    }
}
