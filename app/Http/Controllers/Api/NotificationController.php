<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\NotificationResource;
use App\Models\Campaign;
use App\Models\Event;
use App\Models\Promotion;
use Illuminate\Notifications\DatabaseNotification;
use App\Http\Controllers\Controller;
use App\Http\Requests\SendFCMRequest;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth('vendor')->user() ?? auth('customer')->user();

        // Get all notifications for the user
        $notifications = DatabaseNotification::where('notifiable_type', get_class($user))
            ->where('notifiable_id', $user->id)
            ->latest()
            ->get()
            ->filter(function ($notification) {
                // Decode the notification data
                $data = $notification->data;

                // Get the model type and ID from the notification data
                $modelType = $data['data']['type'] ?? null;
                $modelId = $data['data']['id'] ?? null;

                // If no model type or ID, keep the notification (it shouldn't have a related model)
                if (!$modelType || !$modelId) {
                    return true;
                }

                // Check the model type and make sure it's not deleted
                if (str_contains($modelType, 'offer')) {
                    // For offers, check if the related Promotion exists and is not deleted
                    return Promotion::where('id', $modelId)->where('type', 'offer')->whereNull('deleted_at')->exists();
                } elseif (str_contains($modelType, 'contest')) {
                    // For contests, check if the related Contest exists and is not deleted
                    return Promotion::where('id', $modelId)->where('type', 'contest')->whereNull('deleted_at')->exists();
                } elseif (str_contains($modelType, 'event')) {
                    // For events, check if the related Event exists and is not deleted
                    return Event::where('id', $modelId)->whereNull('deleted_at')->exists();
                } elseif (str_contains($modelType, 'campaign')) {
                    // For campaigns, check if the related Campaign exists and is not deleted
                    return Campaign::where('id', $modelId)->whereNull('deleted_at')->exists();
                }

                return true; // Keep notifications with other types
            });

        return response()->json([
            'code' => 200,
            'data' => NotificationResource::collection($notifications),
        ]);
    }

    public function destroy(Request $request)
    {
        $user = auth('vendor')->user() ?? auth('customer')->user();

        $notification = DatabaseNotification::where('id', $request->input('id'))
            ->where('notifiable_id', $user->id)
            ->where('notifiable_type', get_class($user))
            ->first();

        if (!$notification) {
            return response()->json([
                'code' => 404,
                'message' => 'Notification not found',
            ], 404);
        }

        $notification->delete();

        return response()->json([
            'code' => 200,
            'message' => 'Notification deleted successfully',
        ]);
    }

    public function destroyAll()
    {
        $user = auth('vendor')->user() ?? auth('customer')->user();

        if (!$user) {
            return response()->json([
                'code' => 401,
                'message' => 'Unauthorized',
            ], 401);
        }

        $user->notifications()->delete();

        return response()->json([
            'code' => 200,
            'message' => 'All notifications deleted successfully',
        ]);
    }
}