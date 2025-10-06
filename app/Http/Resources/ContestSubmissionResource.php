<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;
use DB;

class ContestSubmissionResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        DB::enableQueryLog();

        return [
            'id' => $this->id,
            'customer_id' => $this->customer_id,
            'contest_id' => $this->promotion_id,
            'text_content' => $this->text_content,
            'file_path' => $this->file_path,
            'file_url' => $this->file_url,
            'is_file' => $this->is_file,
            'is_url' => $this->is_url,
            'status' => $this->status,
            'created_at' => $this->created_at->toDateTimeString(),
            'contest' => $this->promotion ? [
                'id' => $this->promotion->id,
                'vendor_id' => $this->promotion->vendor_id,
                'phone_number' => $this->promotion->vendor->phone_number,
                'address' => $this->promotion->vendor->outlet_address,
                'opening_time' => $this->promotion->vendor->start_time,
                'closing_time' => $this->promotion->vendor->close_time,
                'title' => $this->promotion->title,
                'description' => $this->promotion->description,
                'terms' => $this->promotion->terms,
                'start_date' => $this->promotion->start_date,
                'end_date' => $this->promotion->end_date,
                'approval' => $this->promotion->approval,
                'participants' => (int) $this->promotion->no_of_participants,
                'is_unlimited' => $this->promotion->is_unlimited,
                'is_required_file' => $this->is_required_file,
                'media' => $this->promotion->media->map(function ($data) {
                    return [
                        'id' => $data->id,
                        'type' => $data->type,
                        'url' => Storage::disk('s3')->url($data->file_path),
                    ];
                }),
            ] : null,
        ];
    }
}
