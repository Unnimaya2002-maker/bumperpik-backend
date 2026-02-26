<?php

namespace App\Services;

use App\Models\Report;

class ReportService
{
    public function getAllCustomerSpecific()
    {
        return Report::with('reportable')->where('customer_id', auth('customer')->id())->latest()->get();
    }

    public function create(array $data)
    {
        $report = Report::create([
            'reportable_id' => $data['reportable_id'],
            'reportable_type' => $this->mapReportableType($data['reportable_type']),
            'customer_id' => auth('customer')->id(),
            'reason' => $data['reason'],
            'details' => $data['details'],
        ]);

        return $report;
    }

    private function mapReportableType(string $type): string
    {
        return match ($type) {
            'offer' => \App\Models\Promotion::class,
            'contest' => \App\Models\Promotion::class,
            'event' => \App\Models\Event::class,
            'campaign' => \App\Models\Campaign::class,
            default => $type,
        };
    }
}