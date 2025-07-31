<?php

namespace App\Http\Controllers\Api;

use App\Http\Resources\NotificationResource;
use Illuminate\Notifications\DatabaseNotification;
use App\Http\Controllers\Controller;
use App\Http\Requests\SendFCMRequest;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index()
    {
        $user = auth('vendor')->user() ?? auth('customer')->user();

        $notifications = DatabaseNotification::where('notifiable_type', get_class($user))
            ->where('notifiable_id', $user->id)
            ->latest()
            ->get();

        return response()->json([
            'code' => 200,
            'data' => NotificationResource::collection($notifications),
        ]);
    }
}