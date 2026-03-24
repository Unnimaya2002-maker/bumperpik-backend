<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\City;
use App\Models\Customer;
use App\Models\MasterNotification;
use App\Notifications\GenericUserNotification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Mail;
use App\Mail\EventApprovalUpdated;
use Illuminate\Http\Request;
use App\Models\Event;

class EventController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:event list')->only('index');
        $this->middleware('can:event edit')->only(['approvalUpdate']);
        $this->middleware('can:event delete')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $events = Event::whereNotNull('vendor_id')->latest()
            ->get();
        return view('events.index', compact('events'));
    }

    public function cityEvents()
    {
        $events = Event::whereNotNull('city')
            ->whereNull('vendor_id') // for admin only
            ->where('city', '!=', '')
            ->get();

        return view('events.city-events', compact('events'));
    }

    /**
     * Create event page.
     */
    public function create()
    {
        $cities = City::orderBy('name', 'asc')->get();
        return view('events.create', compact('cities'));
    }

    /**
     * store event.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'banner_image' => 'required|image|mimes:jpeg,png,jpg|max:30720',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'facebook_link' => 'nullable',
            'instagram_link' => 'nullable',
            'youtube_link' => 'nullable',
            'start_date' => 'required|date|after_or_equal:today',
            'start_time' => 'required',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'end_time' => 'nullable',
        ]);

        if ($request->hasFile('banner_image')) {
            $validated['banner_image'] = Storage::disk('s3')->putFile('events/brand_image', $request->file('banner_image'));
        }

        $validated['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $validated['start_date'])->format('Y-m-d');
        $validated['end_date'] = isset($validated['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $validated['end_date'])->format('Y-m-d')
            : null;

        Event::create($validated);

        return redirect()->back()->with('success', 'Event created successfully!');
    }

    /**
     * edit event page.
     */
    public function edit(Event $event)
    {
        $cities = City::orderBy('name', 'asc')->get();
        return view('events.edit', compact('event', 'cities'));
    }


    /**
     * update event.
     */
    public function update(Request $request, Event $event)
    {
        $createdAt = $event ? $event->created_at->toDateString() : now()->toDateString();

        $validated = $request->validate([
            'banner_image' => 'nullable|image|mimes:jpeg,png,jpg|max:30720',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'address' => 'required|string|max:255',
            'city' => 'nullable|string|max:255',
            'facebook_link' => 'nullable',
            'instagram_link' => 'nullable',
            'youtube_link' => 'nullable',
            'start_date' => 'required|date|after_or_equal:' . $createdAt,
            'start_time' => 'required',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'end_time' => 'nullable',
        ]);

        if ($request->hasFile('banner_image')) {
            if ($event->banner_image && Storage::disk('s3')->exists($event->banner_image)) {
                Storage::disk('s3')->delete($event->banner_image);
            }

            $validated['banner_image'] = Storage::disk('s3')->putFile('events/brand_image', $request->file('banner_image'));
        }

        $validated['start_date'] = \Carbon\Carbon::createFromFormat('d-m-Y', $validated['start_date'])->format('Y-m-d');
        $validated['end_date'] = isset($validated['end_date'])
            ? \Carbon\Carbon::createFromFormat('d-m-Y', $validated['end_date'])->format('Y-m-d')
            : null;
        // dd($validated);
        $event->update($validated);

        return redirect()->back()->with('success', 'Event updated successfully!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Event $event)
    {
        if ($event->banner_image && Storage::disk('s3')->exists($event->banner_image)) {
            Storage::disk('s3')->delete($event->banner_image);
        }

        if (Storage::disk('s3')->exists($event->banner_image)) {
            Storage::disk('s3')->delete($event->banner_image);
        }

        $event->delete();
        return redirect()->back()->with('message', 'Event deleted successfully!');
    }

    /**
     * Update status of the specified resource from resource.
     */
    public function approvalUpdate(Request $request)
    {
        // dd($request);
        $event = Event::findOrFail($request->event_id);

        $reason = $request->approval === 'rejected' ? $request->input('rejection_reason', 'No reason provided.') : null;

        $event->approval = $request->approval;
        $event->rejection_reason = $reason;

        $event->save();

        if ($request->approval === 'rejected') {
            Helper::sendMasterNotification($event->vendor, 'event_rejected', ['id' => $event->id, 'type' => 'event_rejected', 'message' => $request->input('rejection_reason', 'No reason provided.')]);
        } else {
            Helper::sendMasterNotification($event->vendor, 'event_approved', ['id' => $event->id, 'type' => 'event_approved']);
            // $customers = Customer::where('status', 1)->get();
            // $master = MasterNotification::where('type', 'event_added')->first();

            // $fcmService = app(\App\Services\FCMNotificationService::class);

            // foreach ($customers as $notifiable) {
            //     $fcmResult = null;
            //     $payload = [
            //         'id' => $event->id,
            //         'type' => 'event_added'
            //     ];

            //     if (!empty($notifiable->device_token)) {
            //         $fcmResult = $fcmService->sendToDevice(
            //             $notifiable->device_token,
            //             $master->title,
            //             $master->description,
            //             $payload,
            //         );
            //     }

            //     $notifiable->notify(
            //         new GenericUserNotification(
            //             $master->title,
            //             $master->description,
            //             $fcmResult,
            //             $payload
            //         )
            //     );
            // }
        }

        if (!empty($event->vendor->email) && $request->approval === 'rejected') {
            Mail::to($event->vendor->email)->send(new EventApprovalUpdated($event));
        }

        $message = $request->approval === 'rejected' ? 'Event rejected successfully.' : 'Event approved successfully.';

        return back()->with('success', $message);
    }

    public function statusUpdate(Request $request)
    {
        $event = Event::findOrFail($request->event_id);
        $event->is_blocked = $request->is_blocked ? 1 : 0;
        $event->save();

        if ($request->is_blocked === 0) {
            Helper::sendMasterNotification($event->vendor, 'event_block', ['id' => $event->id, 'type' => 'event_block']);
        } else {
            Helper::sendMasterNotification($event->vendor, 'event_unblock', ['id' => $event->id, 'type' => 'event_unblock']);
        }

        return back()->with('success', 'Event status updated successfully.');
    }
}
