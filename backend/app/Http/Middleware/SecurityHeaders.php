<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class SecurityHeaders
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Essential Security Headers
        $response->headers->set('X-Content-Type-Options', 'nosniff');
        $response->headers->set('X-Frame-Options', 'DENY');
        $response->headers->set('X-XSS-Protection', '1; mode=block');
        $response->headers->set('Referrer-Policy', 'strict-origin-when-cross-origin');

        // Enhanced Permissions Policy
        $response->headers->set('Permissions-Policy',
            'geolocation=(), microphone=(), camera=(), magnetometer=(), gyroscope=(), ' .
            'speaker=(), fullscreen=(self), payment=()'
        );

        // Cross-Origin Policies
        $response->headers->set('Cross-Origin-Embedder-Policy', 'require-corp');
        $response->headers->set('Cross-Origin-Opener-Policy', 'same-origin');
        $response->headers->set('Cross-Origin-Resource-Policy', 'same-origin');

        // Content Security Policy (CSP) - enhanced for API
        $csp = $this->buildContentSecurityPolicy($request);
        $response->headers->set('Content-Security-Policy', $csp);

        // HSTS (HTTP Strict Transport Security) - only for HTTPS
        if ($request->secure()) {
            $response->headers->set('Strict-Transport-Security',
                'max-age=31536000; includeSubDomains; preload'
            );
        }

        // Additional Security Headers
        $response->headers->set('X-Permitted-Cross-Domain-Policies', 'none');
        $response->headers->set('X-Download-Options', 'noopen');

        // Remove server information
        $response->headers->remove('X-Powered-By');
        $response->headers->remove('Server');
        $response->headers->remove('X-AspNet-Version');
        $response->headers->remove('X-AspNetMvc-Version');

        // Add security-related cache control for sensitive responses
        if ($this->isSensitiveResponse($request)) {
            $response->headers->set('Cache-Control', 'no-cache, no-store, must-revalidate');
            $response->headers->set('Pragma', 'no-cache');
            $response->headers->set('Expires', '0');
        }

        return $response;
    }

    /**
     * Build Content Security Policy based on request type
     */
    protected function buildContentSecurityPolicy(Request $request): string
    {
        $basePolicy = "default-src 'self'; " .
                     "script-src 'self'; " .
                     "style-src 'self' 'unsafe-inline'; " .
                     "img-src 'self' data: https:; " .
                     "font-src 'self' data:; " .
                     "connect-src 'self'; " .
                     "media-src 'self'; " .
                     "object-src 'none'; " .
                     "frame-src 'none'; " .
                     "base-uri 'self'; " .
                     "form-action 'self'; " .
                     "frame-ancestors 'none';";

        // For API requests, be more restrictive
        if ($request->is('api/*')) {
            return $basePolicy . " script-src 'none'; style-src 'none';";
        }

        // For web requests, allow some inline scripts/styles for admin panels
        return $basePolicy . " script-src 'self' 'unsafe-inline';";
    }

    /**
     * Check if the response contains sensitive information
     */
    protected function isSensitiveResponse(Request $request): bool
    {
        // Consider API responses with authentication data as sensitive
        return $request->is('api/*') &&
               ($request->user() || $request->bearerToken());
    }
}
