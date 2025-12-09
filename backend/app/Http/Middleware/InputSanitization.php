<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class InputSanitization
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Sanitize input data
        $sanitizedData = $this->sanitizeInput($request->all());
        $request->merge($sanitizedData);

        // Validate common security patterns
        $this->validateSecurityPatterns($request);

        $response = $next($request);

        return $response;
    }

    /**
     * Sanitize input data to prevent XSS and other attacks.
     */
    protected function sanitizeInput(array $data): array
    {
        $sanitized = [];

        foreach ($data as $key => $value) {
            if (is_array($value)) {
                $sanitized[$key] = $this->sanitizeInput($value);
            } elseif (is_string($value)) {
                // Remove null bytes and sanitize HTML
                $sanitized[$key] = $this->sanitizeString($value);
            } else {
                $sanitized[$key] = $value;
            }
        }

        return $sanitized;
    }

    /**
     * Sanitize a string value.
     */
    protected function sanitizeString(string $value): string
    {
        // Remove null bytes
        $value = str_replace("\0", '', $value);

        // Remove potentially dangerous characters but keep basic HTML for rich text fields
        // Only strip tags if it's not a rich text field (customize based on your needs)
        if (!$this->isRichTextField($value)) {
            $value = strip_tags($value);
        }

        // Trim whitespace
        $value = trim($value);

        return $value;
    }

    /**
     * Check if a field might contain rich text/HTML.
     */
    protected function isRichTextField(string $fieldName): bool
    {
        $richTextFields = ['description', 'notes', 'comments', 'content', 'body'];

        return in_array(strtolower($fieldName), $richTextFields);
    }

    /**
     * Validate common security patterns.
     */
    protected function validateSecurityPatterns(Request $request): void
    {
        $this->checkForSuspiciousPatterns($request);
        $this->validateFileUploads($request);
        $this->checkRequestSize($request);
    }

    /**
     * Check for suspicious patterns in the request.
     */
    protected function checkForSuspiciousPatterns(Request $request): void
    {
        $suspiciousPatterns = [
            // XSS patterns
            '/<script[^>]*>.*?<\/script>/is',
            '/javascript:/i',
            '/vbscript:/i',
            '/data:\s*text\/html/i',
            '/on\w+\s*=/i',
            '/<iframe[^>]*>.*?<\/iframe>/is',
            '/<object[^>]*>.*?<\/object>/is',
            '/<embed[^>]*>.*?<\/embed>/is',

            // SQL injection patterns
            '/union\s+select/i',
            '/;\s*drop\s+table/i',
            '/--/',
            '/\/\*.*?\*\//',
            '/xp_cmdshell/i',
            '/exec\s*\(/i',
            '/information_schema/i',
            '/load_file\s*\(/i',
            '/into\s+outfile/i',

            // Command injection patterns
            '/\|\||&&|;/',
            '/`.*`/',
            '/\$\(.*\)/',
            '/system\s*\(/i',
            '/shell_exec\s*\(/i',
            '/passthru\s*\(/i',
            '/exec\s*\(/i',
            '/popen\s*\(/i',

            // Directory traversal
            '/\.\.[\/\\\\]/',
            '/%2e%2e[\/\\\\]/i',
            '/\.\.%2f/i',

            // PHP injection
            '/<\?php/i',
            '/base64_decode\s*\(/i',
            '/eval\s*\(/i',
            '/assert\s*\(/i',
            '/preg_replace\s*\(\s*["\']\/.*\/e["\']/i',

            // File inclusion
            '/include\s*\(/i',
            '/require\s*\(/i',
            '/include_once\s*\(/i',
            '/require_once\s*\(/i',
        ];

        $this->checkPatternsInData($request->all(), $suspiciousPatterns, 'Suspicious input pattern detected');

        // Additional checks for headers
        $this->checkSuspiciousHeaders($request);
    }

    /**
     * Validate file uploads.
     */
    protected function validateFileUploads(Request $request): void
    {
        if ($request->hasFile('files') || $request->hasFile('file')) {
            $files = $request->file('files') ?? [$request->file('file')];

            foreach ((array) $files as $file) {
                if ($file && $file->isValid()) {
                    $this->validateSingleFile($file);
                }
            }
        }
    }

    /**
     * Validate a single uploaded file.
     */
    protected function validateSingleFile($file): void
    {
        // Check file extension
        $extension = strtolower($file->getClientOriginalExtension());
        $dangerousExtensions = [
            'php', 'exe', 'bat', 'cmd', 'com', 'phtml', 'php3', 'php4', 'php5', 'php7', 'phps',
            'jsp', 'asp', 'aspx', 'cgi', 'pl', 'py', 'rb', 'sh', 'dll', 'so', 'dylib',
            'jar', 'war', 'ear', 'class', 'swf', 'fla', 'psd', 'ai', 'svg'
        ];

        if (in_array($extension, $dangerousExtensions)) {
            abort(422, 'File type not allowed');
        }

        // Check MIME type
        $mimeType = $file->getMimeType();
        $dangerousMimeTypes = [
            'application/x-php',
            'application/x-httpd-php',
            'application/php',
            'text/php',
            'text/x-php',
            'application/x-bat',
            'application/x-msdos-program',
            'application/x-executable',
            'application/x-shockwave-flash',
            'application/java-archive',
            'application/x-java-archive',
        ];

        if (in_array($mimeType, $dangerousMimeTypes)) {
            abort(422, 'File type not allowed');
        }

        // Check file size (max 10MB)
        $maxSize = config('filesystems.max_upload_size', 10 * 1024 * 1024);
        if ($file->getSize() > $maxSize) {
            abort(422, 'File size too large');
        }

        // Check for null bytes in filename
        $filename = $file->getClientOriginalName();
        if (strpos($filename, "\0") !== false) {
            abort(422, 'Invalid filename');
        }

        // Check for suspicious characters in filename
        if (preg_match('/[<>:"\/\\|?*\x00-\x1f]/', $filename)) {
            abort(422, 'Invalid filename characters');
        }

        // Additional security checks
        $this->checkFileContent($file);
    }

    /**
     * Check file content for potential security issues.
     */
    protected function checkFileContent($file): void
    {
        // For image files, check if they're actually valid images
        $mimeType = $file->getMimeType();
        if (strpos($mimeType, 'image/') === 0) {
            try {
                $imageInfo = getimagesize($file->getPathname());
                if (!$imageInfo) {
                    abort(422, 'Invalid image file');
                }
            } catch (\Exception $e) {
                abort(422, 'Invalid image file');
            }
        }

        // Check for embedded PHP code in text files
        if (in_array($mimeType, ['text/plain', 'text/html', 'application/octet-stream'])) {
            $content = file_get_contents($file->getPathname());
            if (preg_match('/<\?php/i', $content) || preg_match('/<%/i', $content)) {
                abort(422, 'File contains potentially dangerous content');
            }
        }
    }

    /**
     * Check request size limits.
     */
    protected function checkRequestSize(Request $request): void
    {
        $contentLength = $request->header('Content-Length');

        if ($contentLength && $contentLength > 10 * 1024 * 1024) { // 10MB limit
            abort(413, 'Request entity too large');
        }
    }

    /**
     * Check for suspicious headers that might indicate attacks.
     */
    protected function checkSuspiciousHeaders(Request $request): void
    {
        $suspiciousHeaders = [
            'X-Forwarded-For',
            'X-Real-IP',
            'X-Client-IP',
            'X-Forwarded-Host',
            'X-Forwarded-Proto',
            'X-Originating-IP',
            'X-Remote-IP',
            'X-Remote-Addr',
            'X-ProxyUser-Ip',
        ];

        foreach ($suspiciousHeaders as $header) {
            if ($request->hasHeader($header)) {
                $value = $request->header($header);
                // Log potential header injection attempt
                \Illuminate\Support\Facades\Log::warning('Suspicious header detected', [
                    'header' => $header,
                    'value' => $value,
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                ]);
            }
        }

        // Check for multiple values in headers that should be single
        $singleValueHeaders = ['Host', 'User-Agent', 'Accept', 'Accept-Language'];
        foreach ($singleValueHeaders as $header) {
            $values = $request->header($header, [], false);
            if (is_array($values) && count($values) > 1) {
                \Illuminate\Support\Facades\Log::warning('Multiple values in single-value header', [
                    'header' => $header,
                    'values' => $values,
                    'ip' => $request->ip(),
                ]);
            }
        }
    }

    /**
     * Recursively check patterns in data.
     */
    protected function checkPatternsInData($data, array $patterns, string $errorMessage): void
    {
        if (is_array($data)) {
            foreach ($data as $value) {
                $this->checkPatternsInData($value, $patterns, $errorMessage);
            }
        } elseif (is_string($data)) {
            foreach ($patterns as $pattern) {
                if (preg_match($pattern, $data)) {
                    // Log the security violation
                    \Illuminate\Support\Facades\Log::warning('Security pattern detected in input', [
                        'pattern' => $pattern,
                        'data_length' => strlen($data),
                        'ip' => request()->ip(),
                        'user_agent' => request()->userAgent(),
                        'user_id' => auth()->id(),
                    ]);

                    abort(422, $errorMessage);
                }
            }
        }
    }
}