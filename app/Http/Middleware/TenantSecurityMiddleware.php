<?php
// app/Http/Middleware/TenantSecurityMiddleware.php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\RateLimiter;
use Symfony\Component\HttpFoundation\Response;

class TenantSecurityMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Rate limiting per tenant
        $key = 'tenant:' . tenant('id') . ':' . $request->ip();
        
        if (RateLimiter::tooManyAttempts($key, 60)) {
            return response()->json(['message' => 'Too many requests'], 429);
        }

        RateLimiter::hit($key);

        // Input sanitization
        $this->sanitizeInput($request);

        return $next($request);
    }

    private function sanitizeInput(Request $request)
    {
        $input = $request->all();
        
        array_walk_recursive($input, function (&$value) {
            if (is_string($value)) {
                $value = strip_tags($value);
            }
        });

        $request->merge($input);
    }
}