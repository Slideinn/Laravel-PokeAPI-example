<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class VerifySecretKey
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $secretKey = $request->header('X-SUPER-SECRET-KEY');
        $expectedKey = config('app.super_secret_key');

        if (!$secretKey) {
            return response()->json([
                'message' => 'Missing authentication header.',
                'error' => 'X-SUPER-SECRET-KEY header is required.',
            ], 401);
        }

        if (!$expectedKey) {
            // Would be nice to notify the developer about this via email/slack/etc.
            Log::warning('SECRET KEY IS NOT SET!!!');
        }

        if ($expectedKey !== $secretKey) {
            Log::warning('Failed authentication attempt', [
                'ip' => $request->ip(),
                'path' => $request->path(),
            ]);

            return response()->json([
                'message' => 'Invalid authentication credentials.',
                'error' => 'The provided secret key is invalid.',
            ], 401);
        }

        return $next($request);
    }
}

