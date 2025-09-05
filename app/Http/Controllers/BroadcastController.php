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
        $customers = Customer::where('status', 1)->get();
        $vendors = Vendor::where('status', 1)->get();
        return view('broadcasts.create', compact('customers', 'vendors'));
    }

    /**
     * Create a new broadcast and notify all users of the type.
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'message' => 'required|string',
            'type' => 'required|in:App\Models\Vendor,App\Models\Customer',
            'all_vendors' => 'nullable|boolean',
            'all_customers' => 'nullable|boolean',
            'recipients' => 'nullable|array',
            'recipients.*' => 'integer',
        ]);

        $sendAll = false;
        if ($request->type === 'App\Models\Vendor') {
            $sendAll = $request->boolean('all_vendors');
        } elseif ($request->type === 'App\Models\Customer') {
            $sendAll = $request->boolean('all_customers');
        }

        if (!$sendAll && empty($request->recipients)) {
            return back()
                ->withErrors(['recipients' => 'Please select at least one recipient or choose “Send to all”.'])
                ->withInput();
        }

        $broadcast = Broadcast::create($request->only('title', 'message', 'type'));

        $model = $request->type;

        $recipients = $sendAll
            ? $model::query()->get()
            : $model::query()->whereKey($request->recipients)->get();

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

        return redirect()->route('broadcasts.index')->with('success', 'Broadcast sent and notifications delivered successfully.');
    }
}