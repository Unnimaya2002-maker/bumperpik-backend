<?php

namespace App\Mail;

use Illuminate\Support\Facades\Storage;
use Illuminate\Queue\SerializesModels;
use App\Models\VendorSubscription;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;

class SubscriptionInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public $vendor;
    public $vendorSubscription;
    public $subscription;
    public $startDate;
    public $endDate;
    public $data;

    public function __construct($vendor, $vendorSubscription, $subscription, $startDate, $endDate, $data)
    {
        $this->vendor = $vendor;
        $this->vendorSubscription = $vendorSubscription;
        $this->subscription = $subscription;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->data = $data;
    }

    public function build()
    {
        $pdf = Pdf::loadView('pdf-templates.invoice', [
            'vendor' => $this->vendor,
            'vendorSubscription' => $this->vendorSubscription,
            'subscription' => $this->subscription,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'data' => $this->data
        ]);

        $activeSubscription = VendorSubscription::findOrFail($this->vendorSubscription->id);
        $fileName = 'vendor_subscriptions/INV-' . str_pad($activeSubscription->id, 6, '0', STR_PAD_LEFT) . '.pdf';
        Storage::disk('s3')->put($fileName, $pdf->output());
        $activeSubscription->file = $fileName;
        $activeSubscription->save();

        return $this->subject('Your BumperPik Subscription Invoice')
            ->view('emails.subscription-invoice')
            ->with([
                'vendor' => $this->vendor,
            ])
            ->attachFromStorageDisk('s3', $fileName, 'INV-' . str_pad($activeSubscription->id, 6, '0', STR_PAD_LEFT) . '.pdf', [
                'mime' => 'application/pdf',
            ]);
    }
}