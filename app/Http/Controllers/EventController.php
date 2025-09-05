<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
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
        $events = Event::all();
        return view('events.index', compact('events'));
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

        // $reason = $request->approval === 'Rejected' ? $request->input('rejection_reason', 'No reason provided.') : null;
        
        $event->approval = $request->approval;
        // $campaign->rejection_reason = $reason;

        $event->save();

        if ($request->approval === 'rejected') {
            Helper::sendMasterNotification($event->vendor, 'event_rejected');
        } else {
            Helper::sendMasterNotification($event->vendor, 'event_approved');
        }

        if (!empty($event->vendor->email) && $request->approval === 'rejected') {
            Mail::to($event->vendor->email)->send(new EventApprovalUpdated($event));
        }

        return back()->with('success', 'Offer approval updated successfully!');
    }

    public function statusUpdate(Request $request)
    {
        $event = Event::findOrFail($request->event_id);
        $event->is_blocked = $request->is_blocked ? 1 : 0;
        $event->save();

        if ($request->is_blocked === 0) {
            Helper::sendMasterNotification($event->vendor, 'event_block');
        } else {
            Helper::sendMasterNotification($event->vendor, 'event_unblock');
        }

        return back()->with('success', 'Event status updated successfully.');
    }
}
