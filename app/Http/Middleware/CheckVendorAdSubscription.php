<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckVendorAdSubscription
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $vendor = auth('vendor')->user();

        if ($vendor->status != 1) {
            return response()->json([
                'success' => false,
                'message' => 'Your account has been blocked by the administrator. Please contact support for further assistance.'
            ], 403);
        }

        if (!$vendor->activeAdsSubscription()->exists()) {
            return response()->json([
                'success' => false,
                'message' => 'Your ad subscription is not active. Please subscribe to continue.'
            ], 403);
        }

        if ($vendor->approval !== 'Accepted') {

            $message = match ($vendor->approval) {
                'Pending' => 'Your account is currently under review. It will be activated within 15 minutes. If it remains inactive, please contact the administrator.',
                'Rejected' => 'Your account has been rejected by the administrator. Please contact support for further assistance.',
                default => 'Your account is not approved. Please contact the administrator.',
            };

            return response()->json([
                'success' => false,
                'message' => $message
            ], 403);
        }

        return $next($request);
    }
}
