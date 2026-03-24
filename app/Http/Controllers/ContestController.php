<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Mail\ContestApprovalUpdated;
use App\Models\Customer;
use App\Models\MasterNotification;
use App\Models\Promotion;
use App\Notifications\GenericUserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;

class ContestController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:contest list')->only('index');
        $this->middleware('can:contest edit')->only(['approvalUpdate']);
        $this->middleware('can:contest delete')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $contests = Promotion::where('type', 'contest')->latest()->get();
        return view('contests.index', compact('contests'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Promotion $contest)
    {
        foreach ($contest->media as $media) {
            if (Storage::disk('s3')->exists($media->file_path)) {
                Storage::disk('s3')->delete($media->file_path);
            }
        }

        $contest->delete();
        return redirect()->back()->with('message', 'Contest deleted successfully!');
    }

    /**
     * Update status of the specified resource from resource.
     */
    public function approvalUpdate(Request $request)
    {
        $contest = Promotion::findOrFail($request->contest_id);

        $reason = $request->approval === 'Rejected' ? $request->input('rejection_reason', 'No reason provided.') : null;

        $contest->approval = $request->approval;
        $contest->rejection_reason = $reason;

        $contest->save();
        if ($request->approval === 'Rejected') {
            Helper::sendMasterNotification($contest->vendor, 'contest_rejected', ['id' => $contest->id, 'type' => 'contest_rejected', 'message' => $request->input('rejection_reason', 'No reason provided.')]);
        } else {
            Helper::sendMasterNotification($contest->vendor, 'contest_approved', ['id' => $contest->id, 'type' => 'contest_approved']);
            // $customers = Customer::where('status', 1)->get();
            // $master = MasterNotification::where('type', 'contest_added')->first();

            // $fcmService = app(\App\Services\FCMNotificationService::class);

            // foreach ($customers as $notifiable) {
            //     $fcmResult = null;
            //     $payload = [
            //         'id' => $contest->id,
            //         'type' => 'contest_added'
            //     ];

            //     if (!empty($notifiable->device_token)) {
            //         $fcmResult = $fcmService->sendToDevice(
            //             $notifiable->device_token,
            //             $master->title,
            //             $master->description,
            //             $payload
            //         );
            //     }

            //     $notifiable->notify(
            //         new GenericUserNotification(
            //             $master->title,
            //             $master->description,
            //             $fcmResult,
            //             $payload,

            //         )
            //     );
            // }
        }

        if (!empty($contest->vendor->email) && $request->approval === 'Rejected') {

            Mail::to($contest->vendor->email)->send(new ContestApprovalUpdated($contest));
        }

        $message = $request->approval === 'Rejected' ? 'Contest rejected successfully.' : 'Contest approved successfully.';

        return back()->with('success', $message);
    }
}
