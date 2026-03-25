<?php

namespace App\Http\Resources;

use DB;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Storage;

class ContestRegistrationWithSubmissionsResource extends JsonResource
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
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone_number,
            'position' => $this->position,
            'winner' => $this->winner,
            'created_at' => $this->created_at->toDateTimeString(),
            'submissions' => $this->submissions->map(function ($submission) {
                
                $fileInfo = null;
                if ($submission->file_path) {
                    $fileInfo = Storage::disk('s3')->url($submission->file_path);
                } elseif ($submission->file_url) {
                    $fileInfo = $submission->file_url;
                }

                return [
                    'id' => $submission->id,
                    'customer_id' => $submission->customer_id,
                    'contest_id' => $submission->promotion_id,
                    'text_content' => $submission->text_content,
                    'file_path' => $fileInfo,
                    'is_file' => $submission->is_file,
                    'is_url' => $submission->is_url,
                    'status' => $submission->status,
                    'created_at' => $submission->created_at->toDateTimeString(),
                ];
            }),
        ];
    }
}
