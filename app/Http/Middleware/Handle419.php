<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\JsonResponse;


class Handle419
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if ($response->getStatusCode() === 419) {
            if ($request->expectsJson()) {
                return response()->json([
                    'error' => 'session_expired',
                    'message' => 'Your session has expired. Please refresh the page and try again.'
                ], 419);
            }

            return redirect()->route('login')->withErrors([
                'session' => 'Your session has expired. Please log in again.'
            ]);
        }

        return $response;

    }
}
