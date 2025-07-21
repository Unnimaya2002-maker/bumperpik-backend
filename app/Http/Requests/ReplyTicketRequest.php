<?php

namespace App\Http\Requests;

use App\Models\Ticket;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Http\Exceptions\HttpResponseException;

class ReplyTicketRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth('customer')->check() || auth('vendor')->check();
    }

    public function rules(): array
    {
        return [
            'message' => 'required|min:10',
        ];
    }

    public function withValidator(Validator $validator)
    {
        $validator->after(function ($validator) {
            $ticketId = $this->route('ticket');
            $ticket = Ticket::find($ticketId);

            if ($ticket && $ticket->status === 'closed') {
                $validator->errors()->add('ticket_id', 'You cannot reply to a closed ticket.');
            }
        });
    }

    protected function failedValidation(Validator $validator)
    {
        throw new HttpResponseException(
            response()->json([
                'code' => 422,
                'message' => 'Validation failed',
                'errors' => $validator->errors()
            ], 422)
        );
    }
}