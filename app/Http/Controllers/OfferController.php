<?php

namespace App\Http\Controllers;

use App\Helpers\Helper;
use App\Models\Customer;
use App\Models\MasterNotification;
use App\Models\Promotion;
use App\Notifications\GenericUserNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\OfferApprovalUpdated;
use Illuminate\Support\Facades\Storage;

class OfferController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('can:offer list')->only('index');
        $this->middleware('can:offer edit')->only(['approvalUpdate']);
        $this->middleware('can:offer delete')->only('destroy');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $offers = Promotion::where('type', 'offer')->latest()->get();
        return view('offers.index', compact('offers'));
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Promotion $offer)
    {
        if ($offer->brand_logo && Storage::disk('s3')->exists($offer->brand_logo)) {
            Storage::disk('s3')->delete($offer->brand_logo);
        }

        foreach ($offer->media as $media) {
            if (Storage::disk('s3')->exists($media->file_path)) {
                Storage::disk('s3')->delete($media->file_path);
            }
        }

        $offer->delete();
        return redirect()->back()->with('message', '');
    }

    /**
     * Update status of the specified resource from resource.
     */
    public function approvalUpdate(Request $request)
    {
        $offer = Promotion::findOrFail($request->offer_id);

        $reason = $request->approval === 'Rejected' ? $request->input('rejection_reason', 'No reason provided.') : null;

        $offer->approval = $request->approval;
        $offer->rejection_reason = $reason;

        $offer->save();
        if ($request->approval === 'Rejected') {
            Helper::sendMasterNotification($offer->vendor, 'offer_rejected', ['id' => $offer->id, 'type' => 'offer_rejected', 'message' => $request->input('rejection_reason', 'No reason provided.')]);
        } else {
            Helper::sendMasterNotification($offer->vendor, 'offer_approved', ['id' => $offer->id, 'type' => 'offer_approved']);
            // $customers = Customer::where('status', 1)->get();
            // $master = MasterNotification::where('type', 'offer_added')->first();

            // $fcmService = app(\App\Services\FCMNotificationService::class);

            // foreach ($customers as $notifiable) {
            //     $fcmResult = null;
            //     $payload = [
            //         'id' => $offer->id,
            //         'type' => 'offer_added'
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
            //             $payload
            //         )
            //     );
            // }
        }

        if (!empty($offer->vendor->email) && $request->approval === 'Rejected') {
            Mail::to($offer->vendor->email)->send(new OfferApprovalUpdated($offer));
        }

        $message = $request->approval === 'Rejected' ? 'Offer rejected successfully.' : 'Offer approved successfully.';

        return back()->with('success', $message);
    }
}
