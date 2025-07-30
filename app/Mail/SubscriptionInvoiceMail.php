<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use Barryvdh\DomPDF\Facade\Pdf;

class SubscriptionInvoiceMail extends Mailable
{
    use Queueable, SerializesModels;

    public $vendor;
    public $subscription;
    public $startDate;
    public $endDate;
    public $data;

    public function __construct($vendor, $subscription, $startDate, $endDate, $data)
    {
        $this->vendor = $vendor;
        $this->subscription = $subscription;
        $this->startDate = $startDate;
        $this->endDate = $endDate;
        $this->data = $data;
    }

    public function build()
    {
        $pdf = Pdf::loadView('pdf-templates.invoice', [
            'vendor' => $this->vendor,
            'subscription' => $this->subscription,
            'startDate' => $this->startDate,
            'endDate' => $this->endDate,
            'data' => $this->data
        ]);

        return $this->subject('Your BumperPik Subscription Invoice')
            ->view('emails.subscription-invoice')
            ->with([
                'vendor' => $this->vendor,
            ])
            ->attachData($pdf->output(), 'Invoice.pdf', [
                'mime' => 'application/pdf',
            ]);
    }
}