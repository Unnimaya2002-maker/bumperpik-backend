<?php

namespace App\Mail;

use App\Models\SubscribeAdsSubscription;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\SerializesModels;
use App\Models\VendorSubscription;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class AdsSubscriptionInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public $vendor;
    public $vendorSubscription;
    public $subscription;
    public $startDate;
    public $endDate;
    public $data;
    public $amountWithGst;

    public function __construct($vendor, $vendorSubscription, $subscription, $startDate, $endDate, $data, $amountWithGst)
    {
        $this->vendor = $vendor;
        $this->vendorSubscription = $vendorSubscription;
        $this->subscription = $subscription;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->data = $data;
        $this->amountWithGst = $amountWithGst;
    }

    public function build()
    {
        $pdf = Pdf::loadView('pdf-templates.ads-invoice', [
            'vendor' => $this->vendor,
            'vendorSubscription' => $this->vendorSubscription,
            'subscription' => $this->subscription,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'data' => $this->data,
            'amountWithGst' => $this->amountWithGst
        ]);

        $activeSubscription = SubscribeAdsSubscription::findOrFail($this->vendorSubscription->id);
        $fileName = 'vendor_ads_subscriptions/ADINV-' . str_pad($activeSubscription->id, 6, '0', STR_PAD_LEFT) . '.pdf';

        // Try to write to S3, fall back to local 'public' disk if S3 isn't configured or write fails
        $diskUsed = 's3';
        try {
            if (empty(config('filesystems.disks.s3.bucket'))) {
                throw new \Exception('S3 bucket not configured');
            }
            Storage::disk('s3')->put($fileName, $pdf->output());
        } catch (\Throwable $e) {
            // Log the error and use local 'public' disk instead
            \Log::warning('Failed to write invoice to S3, falling back to public disk: ' . $e->getMessage());

            $diskUsed = 'public';
            Storage::disk($diskUsed)->put($fileName, $pdf->output());
        }

        $activeSubscription->file = $fileName;
        $activeSubscription->save();

        $mail = $this->subject('Welcome to Bumperpick – Subscription Confirmation & Invoice')
            ->view('emails.ads-subscription-invoice')
            ->with([
                'vendor' => $this->vendor,
            ]);

        // Attach if file exists on chosen disk
        if (Storage::disk($diskUsed)->exists($fileName)) {
            $mail->attachFromStorageDisk($diskUsed, $fileName, 'INV-' . str_pad($activeSubscription->id, 6, '0', STR_PAD_LEFT) . '.pdf', [
                'mime' => 'application/pdf',
            ]);
        } else {
            \Log::warning('Ads invoice file not found on disk ' . $diskUsed . ': ' . $fileName);
        }

        return $mail;
    }
}
