<?php

namespace App\Http\Controllers;

use App\Models\Broadcast;
use App\Models\Vendor;
use App\Models\Customer;
use App\Notifications\GenericUserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Notification;
use App\Notifications\BroadcastNotification;

class BroadcastController extends Controller
{
    /**
     * Display all broadcasts.
     */
    public function index()
    {
        $broadcasts = Broadcast::latest()->get();
        return view('broadcasts.index', compact('broadcasts'));
    }

    /**
     * Create broadcasts.
     */
    public function create()
    {
        return view('broadcasts.create');
    }

    /**
     * Create a new broadcast and notify all users of the type.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'   => 'required|string|max:255',
            'message' => 'required|string',
            'type'    => 'required|in:App\Models\Vendor,App\Models\Customer',
        ]);

        $broadcast = Broadcast::create($request->only('title', 'message', 'type'));

        $model = $request->type;
        $recipients = $model::whereNotNull('device_token')->get();

        $fcmService = app(\App\Services\FCMNotificationService::class);

        foreach ($recipients as $notifiable) {
            $fcmResult = null;

            if (!empty($notifiable->device_token)) {
                $fcmResult = $fcmService->sendToDevice(
                    $notifiable->device_token,
                    $broadcast->title,
                    $broadcast->message
                );
            }

            $notifiable->notify(
                new GenericUserNotification(
                    $broadcast->title,
                    $broadcast->message,
                    $fcmResult
                )
            );
        }

        return redirect()->back()->with('success', 'Broadcast sent and notifications delivered successfully.');
    }
}