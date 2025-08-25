<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckVendorSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $vendor = auth('vendor')->user();

        if (!$vendor->activeSubscription()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Your subscription is not active. Please subscribe to continue.'
            ], 403);
        }

        return $next($request);
    }
}
